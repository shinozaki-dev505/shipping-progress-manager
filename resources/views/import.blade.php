<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ピッキングデータインポート - 出荷進捗管理システム</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="max-w-3xl mx-auto my-12 px-4">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">出荷進捗管理システム</h1>
            <p class="text-gray-600">上位システム抽出データの取り込み</p>

             <div class="mt-4">
                <a href="{{ url('/') }}" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    進捗管理一覧画面に戻る
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded shadow-xs">
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded shadow-xs">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white p-8 rounded-xl shadow-md border border-gray-100">
            <h2 class="text-xl font-semibold mb-6 text-gray-700 pb-2 border-b border-gray-100">ピッキングリストのインポート</h2>

            <form action="{{ route('import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center bg-gray-50 hover:bg-gray-100 transition-colors">
                    <input type="file" name="file" id="file" accept=".csv,.txt" class="hidden" required>
                    <label for="file" class="cursor-pointer block">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        <span class="text-blue-600 font-medium hover:underline">ファイルを選択</span>
                        <span class="text-gray-500 text-sm block mt-1">またはここにドラッグ＆ドロップ（CSV形式のみ）</span>
                    </label>
                    <p id="file-name" class="mt-3 text-sm text-gray-600 font-medium"></p>
                </div>

                <div class="flex justify-between items-center pt-2">
                    <div>
                        <button type="submit" form="delete-all-form" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 px-4 rounded-lg transition-colors shadow-xs cursor-pointer text-sm">
                            既存データをすべてクリア
                        </button>
                    </div>

                    <div>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg transition-colors shadow-xs cursor-pointer">
                            インポートを実行する
                        </button>
                    </div>
                </div>
            </form>

            <form id="delete-all-form" action="{{ route('shipments.destroyAll') }}" method="POST" onsubmit="return confirm('本当にすべてのデータを削除しますか？この操作は取り消せません。');" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>

<script>
        const fileInput = document.getElementById('file');
        const fileNameArea = document.getElementById('file-name');
        const dropZone = fileInput.closest('.border-2'); // ドロップ領域の要素を取得

        // 1. 【既存】通常のファイル選択ボタンで選ばれた場合
        fileInput.addEventListener('change', function(e) {
            updateFileName(e.target.files[0]);
        });

        // 2. 【追加】エリア内にファイルがドラッグされてきたとき（背景色を少し変えるなどすると親切です）
        dropZone.addEventListener('dragover', function(e) {
            e.preventDefault(); // これがないとドロップイベントが動きません
            dropZone.classList.add('bg-gray-100', 'border-blue-400');
        });

        // エリアから外れたとき
        dropZone.addEventListener('dragleave', function(e) {
            dropZone.classList.remove('bg-gray-100', 'border-blue-400');
        });

        // 3. 【追加】実際にファイルがドロップされたとき
        dropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            dropZone.classList.remove('bg-gray-100', 'border-blue-400');

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                // <input type="file"> の中に、ドロップされたファイルをセットする
                fileInput.files = files;
                // ファイル名を表示する
                updateFileName(files[0]);
            }
        });

        // ファイル名表示を更新する共通の関数
        function updateFileName(file) {
            fileNameArea.textContent = file ? `選択中のファイル: ${file.name}` : '';
        }
    </script>
</body>
</html>