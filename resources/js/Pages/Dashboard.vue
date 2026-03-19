<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import { Bar } from 'vue-chartjs';

import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale
} from 'chart.js'

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale)

const page = usePage()

// dados
const records = ref(page.props.registros?.data || page.props.registros || [])

const totalRecords = ref(page.props.registros?.total || 0)

// estados
const file = ref(null)
const fileInput = ref(null)
const search = ref(page.props.filters?.search || '')
const selectedStatus = ref(null)

// cores
const statusColors = {
  'Concluído': '#10b981',
  'Em andamento': '#3b82f6',
  'Pendente': '#f59e0b',
  'Atrasado': '#ef4444',
  'Sem status': '#6b7280'
}

// filtro principal
const filteredRecords = computed(() => {
  let result = records.value

  if (search.value) {
    const termo = search.value.replace(/\D/g, '')

    result = result.filter(r =>
      String(r.codigo_inep || '').includes(termo)
    )
  }

  if (selectedStatus.value) {
    result = result.filter(r =>
      (r.status_ri || 'Sem status') === selectedStatus.value
    )
  }

  return result
})

// 🔥 gráfico NÃO depende do filtro por status (melhor UX)
const statusChartData = computed(() => {
  const map = {}

  records.value.forEach(r => {
    const status = r.status_ri || 'Sem status'
    map[status] = (map[status] || 0) + 1
  })

  const sorted = Object.entries(map).sort((a, b) => b[1] - a[1])

  const labels = sorted.map(([key]) => key)
  const data = sorted.map(([_, value]) => value)

  return {
    labels,
    datasets: [
      {
        label: 'Quantidade por Status',
        data,
        backgroundColor: labels.map(l => statusColors[l] || '#999')
      }
    ]
  }
})

// opções gráfico
const chartOptions = {
  responsive: true,
  plugins: {
    tooltip: {
      callbacks: {
        label: (context) => {
          const dataset = context.dataset.data || []
          const total = dataset.reduce((a, b) => a + b, 0)

          if (!total) return '0'

          const value = context.raw
          const percent = ((value / total) * 100).toFixed(1)

          return `${value} (${percent}%)`
        }
      }
    },
    legend: {
      display: false
    }
  },
  onClick: (evt, elements) => {
    if (!elements || !elements.length) return

    const index = elements[0].index
    const status = statusChartData.value.labels[index]

    if (!status) return

    selectedStatus.value =
      selectedStatus.value === status ? null : status
  }
}

// debounce busca
let timeout = null

watch(search, (value) => {
  clearTimeout(timeout)

  timeout = setTimeout(() => {
    router.get('/dashboard',
      { search: value },
      {
        preserveState: true,
        replace: true,
        only: ['registros', 'filters']
      }
    )
  }, 400)
})

// evitar memory leak
onBeforeUnmount(() => {
  clearTimeout(timeout)
})

// atualização dos dados
watch(() => page.props.registros, (val) => {
  if (!val) return
  records.value = val.data || val
})

// upload
const handleFileUpload = (e) => {
  const selectedFile = e.target.files[0]
  if (!selectedFile) return

  file.value = selectedFile

  const formData = new FormData()
  formData.append('file', selectedFile)

  router.post('/upload-xml', formData, {
    forceFormData: true,
    onSuccess: () => {
      router.reload({ only: ['registros'] })
    },
    onError: (err) => {
      console.error(err)
    }
  })
}

// limpar arquivo
const clearFile = () => {
  file.value = null

  if (fileInput.value) {
    fileInput.value.value = null
  }

  router.reload({ only: ['registros'] })
}
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
    </template>

    <div class="py-10">
      <div class="max-w-7xl mx-auto px-6">

        <!-- Top Controls -->
        <div class="flex flex-col md:flex-row gap-4 items-center justify-between mb-6">

          <input
            v-model="search"
            type="text"
            placeholder="Filtrar por código INEP"
            class="w-full md:w-1/3 px-4 py-2 border rounded-xl shadow-sm focus:ring focus:ring-blue-200"
          />

          <label class="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded-xl shadow hover:bg-blue-700 transition">
            Upload Arquivo
            <input
              ref="fileInput"
              type="file"
              class="hidden"
              @change="handleFileUpload"
              accept=".xml, .xls, .xlsx, .csv"
            />
          </label>
        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

          <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-gray-500">Total Registros</p>
            <h3 class="text-2xl font-bold">{{ totalRecords }}</h3>
          </div>

          <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-gray-500">Filtrados</p>
            <h3 class="text-2xl font-bold">{{ filteredRecords.length }}</h3>
          </div>

          <div class="bg-white p-6 rounded-2xl shadow">
            <p class="text-gray-500">Arquivo</p>

            <div class="flex items-center justify-between">
              <h3 class="text-sm truncate">
                {{ file ? file.name : 'Nenhum arquivo' }}
              </h3>

              <button
                v-if="file"
                @click="clearFile"
                class="ml-3 bg-red-500 hover:bg-red-600 text-white text-xs px-2 py-1 rounded-lg"
              >
                ✕
              </button>
            </div>
          </div>

        </div>

        <!-- Tabela -->
        <div class="bg-white rounded-2xl shadow overflow-auto max-h-[600px]">
          <table class="min-w-full text-sm text-left">
            <thead class="bg-gray-100">
              <tr>
                <th class="px-4 py-2">Código INEP</th>
                <th class="px-4 py-2">Nome da Escola</th>
                <th class="px-4 py-2">UF</th>
                <th class="px-4 py-2">Município</th>
                <th class="px-4 py-2">Endereço</th>
                <th class="px-4 py-2">Latitude</th>
                <th class="px-4 py-2">Longitude</th>
                <th class="px-4 py-2">Velocidade DL</th>
                <th class="px-4 py-2">Solução Proposta</th>
                <th class="px-4 py-2">Fase</th>
                <th class="px-4 py-2">Fornecedor RI</th>
                <th class="px-4 py-2">Contrato RI</th>
                <th class="px-4 py-2">Status RI</th>
                <th class="px-4 py-2">Data Previsão RI</th>
                <th class="px-4 py-2">Data Real RI</th>
                <th class="px-4 py-2">Replanejamento RI</th>
                <th class="px-4 py-2">Diário de Bordo RI</th>
                <th class="px-4 py-2">Fornecedor RE</th>
                <th class="px-4 py-2">Contrato RE</th>
                <th class="px-4 py-2">Status RE</th>
                <th class="px-4 py-2">Data Previsão RE</th>
                <th class="px-4 py-2">Data Real RE</th>
                <th class="px-4 py-2">Replanejamento RE</th>
                <th class="px-4 py-2">Diário de Bordo RE</th>
                <th class="px-4 py-2">RDO Status</th>
                <th class="px-4 py-2">Data Planejamento RDO</th>
                <th class="px-4 py-2">Data Aprovação RDO</th>
                <th class="px-4 py-2">Diário de Bordo RDO</th>
                <th class="px-4 py-2">Concluída EACE?</th>
                <th class="px-4 py-2">Totalmente Concluída?</th>
                <th class="px-4 py-2">Faturado?</th>
                <th class="px-4 py-2">Status Equipamentos</th>
                <th class="px-4 py-2">Exclusiva Educação Infantil?</th>
                <th class="px-4 py-2">SG2016P - Switch</th>
                <th class="px-4 py-2">EAP610 - Access Point</th>
                <th class="px-4 py-2">ER605 - Simetbox</th>
                <th class="px-4 py-2">ER7212PC - Controladora</th>
                <th class="px-4 py-2">Nobreak</th>
                <th class="px-4 py-2">Monitoramento está OK?</th>
                <th class="px-4 py-2">NOC</th>
              </tr>
            </thead>

            <tbody>
              <tr
                v-for="(item, index) in filteredRecords"
                :key="index"
                class="border-t hover:bg-gray-50"
              >
                <td class="px-4 py-2">{{ item.codigo_inep }}</td>
                <td class="px-4 py-2">{{ item.nome_da_escola }}</td>
                <td class="px-4 py-2">{{ item.uf }}</td>
                <td class="px-4 py-2">{{ item.municipio }}</td>
                <td class="px-4 py-2">{{ item.endereco }}</td>
                <td class="px-4 py-2">{{ item.latitude }}</td>
                <td class="px-4 py-2">{{ item.longitude }}</td>
                <td class="px-4 py-2">{{ item.velocidade_dl_minima_mbps }}</td>
                <td class="px-4 py-2">{{ item.solucao_proposta }}</td>
                <td class="px-4 py-2">{{ item.fase }}</td>
                <td class="px-4 py-2">{{ item.fornecedor_ri }}</td>
                <td class="px-4 py-2">{{ item.contrato_ri }}</td>
                <td class="px-4 py-2">{{ item.status_ri }}</td>
                <td class="px-4 py-2">{{ item.data_previsao_ri }}</td>
                <td class="px-4 py-2">{{ item.data_real_ri }}</td>
                <td class="px-4 py-2">{{ item.replanejamento_ri }}</td>
                <td class="px-4 py-2">{{ item.diario_de_bordo_ri }}</td>
                <td class="px-4 py-2">{{ item.fornecedor_re }}</td>
                <td class="px-4 py-2">{{ item.contrato_re }}</td>
                <td class="px-4 py-2">{{ item.status_re }}</td>
                <td class="px-4 py-2">{{ item.data_previsao_re }}</td>
                <td class="px-4 py-2">{{ item.data_real_re }}</td>
                <td class="px-4 py-2">{{ item.replanejamento_re }}</td>
                <td class="px-4 py-2">{{ item.diario_de_bordo_re }}</td>
                <td class="px-4 py-2">{{ item.rdo_status }}</td>
                <td class="px-4 py-2">{{ item.data_planejamento_rdo }}</td>
                <td class="px-4 py-2">{{ item.data_aprovacao_rdo }}</td>
                <td class="px-4 py-2">{{ item.diario_de_bordo_rdo }}</td>
                <td class="px-4 py-2">{{ item.concluida_eace }}</td>
                <td class="px-4 py-2">{{ item.totalmente_concluida }}</td>
                <td class="px-4 py-2">{{ item.faturado }}</td>
                <td class="px-4 py-2">{{ item.status_equipamentos }}</td>
                <td class="px-4 py-2">{{ item.exclusiva_educacao_infantil }}</td>
                <td class="px-4 py-2">{{ item.sg2016p_switch }}</td>
                <td class="px-4 py-2">{{ item.eap610_access_point }}</td>
                <td class="px-4 py-2">{{ item.er605_simetbox }}</td>
                <td class="px-4 py-2">{{ item.er7212pc_controladora }}</td>
                <td class="px-4 py-2">{{ item.nobreak }}</td>
                <td class="px-4 py-2">{{ item.monitoramento_esta_ok }}</td>
                <td class="px-4 py-2">{{ item.noc }}</td>
              </tr>

              <tr v-if="filteredRecords.length === 0">
                <td colspan="6" class="text-center py-6 text-gray-400">
                  Nenhum resultado encontrado
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Paginação -->
          <div class="flex gap-2 mt-4 flex-wrap">
            <button
              v-for="link in page.props.registros?.links || []"
              :key="link.label"
              v-html="link.label"
              :disabled="!link.url"
              @click="router.visit(link.url)"
              class="px-3 py-1 border rounded hover:bg-gray-100 disabled:opacity-50"
            />
          </div>
        </div>

        <!-- Gráfico -->
        <div class="bg-white p-6 rounded-2xl shadow mt-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">
            Distribuição por Status (RI)
            </h3>

            <button
            v-if="selectedStatus"
            @click="selectedStatus = null"
            class="text-sm text-red-500 hover:underline"
            >
            Limpar filtro
            </button>
        </div>

        <Bar :data="statusChartData" :options="chartOptions" />

        <p v-if="selectedStatus" class="mt-3 text-sm text-gray-500">
            Filtrando por: <strong>{{ selectedStatus }}</strong>
        </p>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>
