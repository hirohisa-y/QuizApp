<x-layout title="ここにタイトル">
    <div class="max-w-[880px]">
        <div class="bg-indigo-600 text-white shadow">
          <div class="max-w-3xl mx-auto px-4 py-5">
            <h1 class="text-2xl font-bold">採点結果</h1>
          </div>
        </div>
        <div class="px-4 py-8 space-y-6">
          <div class="rounded-xl border border-gray-200 p-5 flex flex-wrap items-center justify-between gap-4">
              <p class="text-lg">正解数:
                <span class="text-3xl font-bold text-indigo-600">3</span>
                <span>/10</span>
              </p>
              <div class="flex items-center gap-3">
                  <button class="inline-flex items-center gap-2 rounded-lg border border-yellow px-4 py-2 text-sm font-semibold text-yellow-600 hover:bg-yellow-100 transition cursor-pointer">
                    <span>⭐️</span>
                    <span>お気に入り登録</span>
                  </button>
                  <button class="p-2 cursor-pointer hover:bg-blue-50 transition">
                    <span>👍</span>
                  </button>
              </div>
          </div>
        </div>
        <div class="space-y-5">
          <div class="rounded-xl shadow-sm border border-gray-200 border-l-4 border-l-green-500 p-5 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <h2 class="font-semibold text-base sm:text-lg leading-relaxed brake-words">
                  <span class="text-indigo-600 mr-1">Q1.</span>
                  ここに問題文が入ります。ここに問題文が入ります。ここに問題文が入ります。ここに問題文が入ります。ここに問題文が入ります。
                </h2>
                <span class="rounded-full px-3 py-1 text-xs font-bold bg-green-100 text-green-700 shrink-0">○正解</span>
            </div>
            <div class="grid sm:grid-cols-2 gap-3 text-sm">
              <div class="rounded-lg p-3 bg-green-50">
                <div class="text-gray-500 mb-1">あなたの回答</div>
                <div class="font-semibold text-green-700">1.sample</div>
              </div>
              <div class="rounded-lg p-3 bg-green-50">
                <div class="text-gray-500 mb-1">正解</div>
                <div class="font-semibold text-green-700">1.sample</div>
              </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 text-sm leading-relaxed">
              <p class="font-semibold text-gray-600 mb-1">解説</p>
              <p>これは解説です。これは解説です。これは解説です。これは解説です。これは解説です。これは解説です。</p>
            </div>
          </div>
          <div class="rounded-xl shadow-sm border border-gray-200 border-l-4 border-l-red-500 p-5 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <h2 class="font-semibold text-base sm:text-lg leading-relaxed brake-words">
                  <span class="text-indigo-600 mr-1">Q2.</span>
                  ここに問題文が入ります。ここに問題文が入ります。ここに問題文が入ります。ここに問題文が入ります。ここに問題文が入ります。
                </h2>
                <span class="rounded-full px-3 py-1 text-xs font-bold bg-red-100 text-red-700 shrink-0">✖️不正解</span>
            </div>
            <div class="grid sm:grid-cols-2 gap-3 text-sm">
              <div class="rounded-lg p-3 bg-red-50">
                <div class="text-gray-500 mb-1">あなたの回答</div>
                <div class="font-semibold text-red-700">1.sample</div>
              </div>
              <div class="rounded-lg p-3 bg-green-50">
                <div class="text-gray-500 mb-1">正解</div>
                <div class="font-semibold text-green-700">1.sample</div>
              </div>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 text-sm leading-relaxed">
              <p class="font-semibold text-gray-600 mb-1">解説</p>
              <p>これは解説です。これは解説です。これは解説です。これは解説です。これは解説です。これは解説です。</p>
            </div>
          </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 pt-4">
          <a class="flex-1 text-center rounded-lg border border-gray-300 bg-white px-6 py-3 font-semibold text-gray-700 hover:bg-gray-100 transition cursor-pointer">クイズ一覧へ</a>
          <a class="flex-1 text-center rounded-lg border bg-indigo-700 px-6 py-3 font-semibold text-white hover:bg-indigo-500 transition cursor-pointer">もう一度チャレンジ</a>
        </div>
    </div>
</x-layout>