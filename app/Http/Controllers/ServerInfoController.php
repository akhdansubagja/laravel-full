<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServerInfoController extends Controller
{
    public function index(): View
    {
        $dbInfo = [
            'connected' => false,
            'version' => '-',
            'charset' => '-',
            'ping_ms' => 0,
            'tables' => [],
            'error' => null,
        ];

        try {
            $start = microtime(true);
            $dbInfo['version'] = (string) DB::selectOne('SELECT VERSION() AS v')->v;
            $dbInfo['ping_ms'] = round((microtime(true) - $start) * 1000, 2);
            $dbInfo['charset'] = (string) DB::selectOne('SELECT @@character_set_database AS c')->c;
            $dbInfo['connected'] = true;

            foreach (['categories', 'assets', 'activity_logs', 'migrations'] as $table) {
                try {
                    $dbInfo['tables'][$table] = [
                        'exists' => true,
                        'count' => (int) DB::table($table)->count(),
                    ];
                } catch (\Throwable) {
                    $dbInfo['tables'][$table] = ['exists' => false, 'count' => 0];
                }
            }
        } catch (\Throwable $ex) {
            $dbInfo['error'] = $ex->getMessage();
        }

        $extensions = [
            'pdo' => 'PDO Core',
            'pdo_mysql' => 'PDO MySQL / MariaDB',
            'mbstring' => 'Multibyte String',
            'openssl' => 'OpenSSL',
            'fileinfo' => 'Fileinfo',
            'tokenizer' => 'Tokenizer',
            'xml' => 'XML',
            'ctype' => 'Ctype',
            'intl' => 'Intl (opsional)',
            'curl' => 'cURL (opsional)',
        ];

        $staticAssetsOk = file_exists(public_path('css/app.css')) && file_exists(public_path('js/app.js'));

        return view('server.index', [
            'dbInfo' => $dbInfo,
            'extensions' => $extensions,
            'staticAssetsOk' => $staticAssetsOk,
        ]);
    }
}
