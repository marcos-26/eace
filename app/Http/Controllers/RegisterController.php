<?php

namespace App\Http\Controllers;

use App\Models\Register;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class RegisterController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');

        $registros = Register::query()
            ->when($search, function ($query, $search) {
                $search = preg_replace('/\D/', '', $search);

                $query->where('codigo_inep', 'like', "%{$search}%");
            })
            ->orderBy('id', 'asc')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Dashboard', [
            'registros' => $registros,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        $file = $request->file('file');

        Log::info('Arquivo recebido: ' . $file->getClientOriginalName());

        $rows = Excel::toArray([], $file)[0];

        if (count($rows) <= 1) {
            return back()->with('error', 'Planilha vazia ou inválida');
        }

        $header = array_map('strtolower', $rows[0]);

        foreach (array_slice($rows, 1) as $row) {

            $data = array_combine($header, $row);

            if (!$data) {
                continue;
            }

            $mappedData = [];

            foreach ($data as $key => $value) {
                if ($key === "") {
                    continue;
                }

                // transforma nomes do Excel em snake_case
                $field = strtolower($key);
                $field = str_replace(
                    ['á', 'à', 'ã', 'â', 'ä', 'é', 'è', 'ê', 'ë', 'í', 'ì', 'î', 'ï', 'ó', 'ò', 'õ', 'ô', 'ö', 'ú', 'ù', 'û', 'ü', 'ç', ' ', '-'],
                    ['a', 'a', 'a', 'a', 'a', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'c', '_', '_'],
                    $field
                );

                // parse de datas do Excel
                if (str_contains($field, 'data')) {
                    try {
                        if (is_numeric($value)) {
                            // data numérica do Excel
                            $value = Carbon::instance(Date::excelToDateTimeObject($value))
                                ->format('Y-m-d');
                        } else {
                            // data como string (ex: 13/02/2026)
                            $value = Carbon::createFromFormat('d/m/Y', trim($value))
                                ->format('Y-m-d');
                        }
                    } catch (\Exception $e) {
                        $value = null;
                    }
                }

                //parse latitude e longitude
                if (is_string($value)) {
                    // detecta padrão brasileiro de número
                    if (preg_match('/^-?\d+,\d+$/', $value)) {
                        $value = str_replace(',', '.', $value);
                    }
                }

                $mappedData[$field] = $value !== null ? (string) $value : null;
            }

            // cria o registro
            Register::create($mappedData);
        }

        return redirect()->route('dashboard')->with([
            'success' => 'Importação concluída!',
        ]);
    }
}
