<x-layout title="ここにタイトル">
    <div class="max-w-[880px]">
        <div class="flex items-center justify-between border-b-2 border-black py-1 pb-4">
            <p class="text-sm font-medium">クイズ作成者</p>
            <div class="flex items-center">
                <button class="h-11 px-5 border-2 border-black text-sm font-medium hover:bg-black hover:text-white">お気に入り登録</button>
                <button id="like-btn" class="w-11 h-11 border-2 border-black -ml-0.5 hover:bg-black">👍</button>
            </div>
        </div>
        <div class="pt-5 pb-5">
            <h1 class="text-xl">クイズタイトル</h1>
            <p class="mt-10 pl-6 border-l-2">説明</p>
        </div>
        <div class="flex justify-center">
            <button class="w-30 py-2 items-center bg-blue-500 text-white rounded-xl">開始</button>
        </div>
    </div>
</x-layout>