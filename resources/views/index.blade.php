<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>出荷進捗管理一覧 - 出荷進捗管理システム</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="max-w-7xl mx-auto my-8 px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-8 border-b border-gray-200 pb-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">出荷進捗管理システム</h1>
                <p class="text-sm text-gray-500 mt-1">本日のピッキング・出荷進捗状況</p>
            </div>
            <div>
                <a href="{{ route('import.form') }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors shadow-xs">
                    <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v1a3 3 0 00-3-3H7a3 3 0 00-3 3zM12 14a3 3 0 01-3-3V4a3 3 0 116 0v7a3 3 0 01-3 3z"></path>
                    </svg>
                    ピッキングデータCSV取込
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-50 border-l-4 border-green-500 text-green-700 rounded text-sm shadow-xs">
                {{ session('success') }}
            </div>
        @endif

        //進捗のサマリー件数を上部に表示させるダッシュボード化
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">総指示件数</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $counts['total'] }} <span class="text-sm font-normal text-gray-500">件</span></p>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-amber-500 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-amber-600">準備中</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $counts['waiting'] }} <span class="text-sm font-normal text-gray-500">件</span></p>
                </div>
                <div class="p-3 bg-amber-50 rounded-lg text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-blue-500 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-600">ピッキング中</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $counts['picking'] }} <span class="text-sm font-normal text-gray-500">件</span></p>
                </div>
                <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8a2 2 0 00-2 2v3a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H9m11 0a2 2 0 012 2v11a2 2 0 01-2 2H4a2 2 0 01-2-2V9a2 2 0 012-2h1m15 4h.01M21 16h.01"></path></svg>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-emerald-500 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-emerald-600">出荷済</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $counts['completed'] }} <span class="text-sm font-normal text-gray-500">件</span></p>
                </div>
                <div class="p-3 bg-emerald-50 rounded-lg text-emerald-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>
        </div>       

        <div class="mb-6 p-6 bg-white rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                表示データのフィルタ検索
            </h3>

            <form action="{{ url('/') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                
                <div>
                    <label for="customer_name" class="block text-xs font-medium text-gray-600 mb-1">取引先名称</label>
                    <input type="text" name="customer_name" id="customer_name" 
                           value="{{ $search_customer_name ?? '' }}" 
                           placeholder="例: サンオー" 
                           class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-hidden">
                </div>

                <div>
                    <label for="delivery_date" class="block text-xs font-medium text-gray-600 mb-1">納入指示日</label>
                    <input type="date" name="delivery_date" id="delivery_date" 
                           value="{{ $search_delivery_date ?? '' }}" 
                           class="w-full bg-gray-50 border border-gray-300 rounded-lg p-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-hidden">
                </div>

                <div class="flex space-x-2">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg text-sm transition-colors shadow-xs cursor-pointer text-center">
                        検索する
                    </button>
                    
                    <a href="{{ url('/') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-lg text-sm transition-colors text-center cursor-pointer flex items-center justify-center">
                        クリア
                    </a>
                </div>
            </form>
        </div>
        <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-100 text-gray-700 uppercase font-semibold text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5 w-40">ステータス</th>
                        <th class="px-6 py-3.5">納入指示日</th>
                        <th class="px-6 py-3.5">時間</th>
                        <th class="px-6 py-3.5">取引先</th>
                        <th class="px-6 py-3.5">部品番号</th>
                        <th class="px-6 py-3.5">部品名称</th>
                        <th class="px-6 py-3.5 text-right">数</th>
                        <th class="px-6 py-3.5 text-right">SNP</th>
                        <th class="px-6 py-3.5 text-right">箱数</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($shipments as $shipment)
                        <tr class="hover:bg-gray-50 transition-colors">
                            
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form action="{{ route('shipments.updateStatus', $shipment->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="search_customer_name" value="{{ $search_customer_name }}">
                                    <input type="hidden" name="search_delivery_date" value="{{ $search_delivery_date }}">
                                    
                                    <select name="status" onchange="this.form.submit()" class="text-xs font-semibold rounded-full px-2.5 py-1 border cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors
                                        {{ $shipment->status === '準備中' ? 'bg-gray-100 text-gray-700 border-gray-300' : '' }}
                                        {{ $shipment->status === 'ピッキング中' ? 'bg-amber-100 text-amber-800 border-amber-300' : '' }}
                                        {{ $shipment->status === '出荷済' ? 'bg-green-100 text-green-800 border-green-300' : '' }}
                                    ">
                                        <option value="準備中" {{ $shipment->status === '準備中' ? 'selected' : '' }}>準備中</option>
                                        <option value="ピッキング中" {{ $shipment->status === 'ピッキング中' ? 'selected' : '' }}>ピッキング中</option>
                                        <option value="出荷済" {{ $shipment->status === '出荷済' ? 'selected' : '' }}>出荷済</option>
                                    </select>
                                </form>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                {{ $shipment->delivery_date }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                {{ $shipment->delivery_time }}
                            </td>
                            <td class="px-6 py-4 max-w-xs truncate text-gray-700" title="{{ $shipment->customer_name }}">
                                <span class="text-xs text-gray-400 block">{{ $shipment->customer_code }}</span>
                                {{ $shipment->customer_name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-gray-900">
                                {{ $shipment->part_number }}
                            </td>
                            <td class="px-6 py-4 max-w-xs truncate text-gray-600" title="{{ $shipment->part_name }}">
                                {{ $shipment->part_name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-semibold text-gray-900">
                                {{ number_format($shipment->quantity) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-gray-500">
                                {{ number_format($shipment->snp) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right font-bold text-blue-600">
                                {{ $shipment->snp > 0 ? ceil($shipment->quantity / $shipment->snp) : 0 }} 箱
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                データが登録されていません。右上のボタンからCSVファイルをインポートしてください。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>