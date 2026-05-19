<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ShipmentController extends Controller
{
    // 🌟 1. 出荷・ピッキング進捗一覧画面を表示するメソッド
    public function index(Request $request)
    {
        // 既存の検索クエリ構築部分（$query = ...）はそのまま残す
        $query = \App\Models\Shipment::query(); // 例：お使いのモデル名に合わせてください

        if ($request->filled('customer_name')) {
            $query->where('customer_name', 'like', '%' . $request->customer_name . '%');
        }
        if ($request->filled('delivery_date')) {
            $query->where('delivery_date', $request->delivery_date);
        }

        // --- 【ここを追加】ステータス別の件数を集計 ---
        // ※ 検索結果に基づいた件数にする場合は $query を使います。
        // ※ もし検索に関係なく「全体の残り件数」を出したい場合は、新しくクエリを作ってもOKです。
        $shipmentsForCount = $query->get();

        $counts = [
            'total' => $shipmentsForCount->count(),
            'waiting' => $shipmentsForCount->where('status', '準備中')->count(),
            'picking' => $shipmentsForCount->where('status', 'ピッキング中')->count(),
            'completed' => $shipmentsForCount->where('status', '出荷済')->count(),
        ];
        // --------------------------------------------

        // 4. 条件に合うデータを取得（納入指示日の昇順でソート）
        $shipments = $query->orderBy('delivery_date', 'asc')->get();

        // 5. 取得したデータと、集計した件数、検索ワードを一緒にビューへ渡す
        return view('index', [
            'shipments' => $shipments,
            'search_customer_name' => $request->customer_name,
            'search_delivery_date' => $request->delivery_date,
            'counts' => $counts, // 【ここを追加】
        ]);
    }

    // 2. インポート画面を表示
    public function showImportForm()
    {
        return view('import');
    }

    // 3. CSVファイルのインポート処理
    public function import(Request $request)
    {
        // ファイルが選択されているか、CSV形式かをチェック
        $request->validate([
            'file' => 'required|mimes:csv,txt',
        ]);

        // ★追加：インポートする前に、現在の出荷データをすべて削除する
        \App\Models\Shipment::truncate();

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');

        // 1行目（ヘッダー：取引先コード、取引先名称など）をスキップ
        fgetcsv($handle);

        // 2行目以降を1行ずつ読み込む
        while (($row = fgetcsv($handle)) !== FALSE) {

            // 行データ全体の文字コードを Shift_JIS(CP932) から UTF-8 に一括変換する
            mb_convert_variables('UTF-8', 'SJIS-win', $row);

            if (empty($row[0])) continue; // 空行はスキップ

            // --- Excelシリアル値の変換ロジック ---
            $deliveryDate = null;
            if (is_numeric($row[3])) {
                $deliveryDate = Carbon::instance(ExcelDate::excelToDateTimeObject($row[3]))->format('Y-m-d');
            } else {
                $deliveryDate = Carbon::parse($row[3])->format('Y-m-d');
            }

            $deliveryTime = null;
            if (is_numeric($row[6])) {
                $totalMinutes = round($row[6] * 24 * 60);
                $hours = floor($totalMinutes / 60);
                $minutes = $totalMinutes % 60;
                $deliveryTime = sprintf('%02d:%02d', $hours, $minutes);
            } else {
                $deliveryTime = $row[6];
            }
            // ------------------------------------

            // データベースに保存
            Shipment::create([
                'customer_code' => $row[0],  // 取引先コード
                'customer_name' => $row[1],  // 取引先名称
                'delivery_date' => $deliveryDate,
                'delivery_time' => $deliveryTime,
                'part_number'   => $row[7],  // 部品番号
                'part_name'     => $row[8],  // 部品名称
                'quantity'      => (int)$row[16], // 納入数
                'snp'           => (int)$row[18], // SNP
                'status'        => '準備中',       // 初期ステータス
            ]);
        }

        fclose($handle);

        return redirect()->route('import.form')->with('success', 'ピッキングデータのインポートが完了しました！');
    }

    // 🌟 以下の updateStatus メソッドを追加します
    // ステータスを更新する処理
    public function updateStatus(Request $request, $id)
    {
        // 1. ステータスの更新処理（既存の処理をそのまま残す）
        $shipment = \App\Models\Shipment::findOrFail($id);
        $shipment->status = $request->status;
        $shipment->save();

        // 2. ★リダイレクト時に元の検索条件をクエリパラメータとして引き継ぐ
        return redirect()->route('shipments.index', [
            'customer_name' => $request->search_customer_name,
            'delivery_date' => $request->search_delivery_date,
        ])->with('success', 'ステータスを更新しました。');
    }

    //データ削除
    public function destroyAll()
    {
        // 全データを削除
        \App\Models\Shipment::truncate();

        // URLでトップページ（/）を指定して戻す
        return redirect('/')->with('success', 'すべての出荷データをクリアしました。');
    }
}