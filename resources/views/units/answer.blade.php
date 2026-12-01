<x-layout title="ここにタイトル">
    <div class="max-w-[880px]">
        <div>
          <h1 class="text-center text-2xl font-bold">ユニットタイトル</h1>
          <p class="mt-2 text-center text-sm text-slate-500">第１問/全１０問</p>
        </div>
        <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50 p-5">
          <h2 class="mb-2 text-sm font-semibold text-indigo-600">問題</h2>
          <p class="whitespace-pre-line leading-relaxed">ここに問題文が入ります
            長文の問題がここに入ります
          </p>
        </div>
        <div class="mt-8">
          <div class="grid grid-cols-2 gap-4">
            <label class="cursor-pointer">
              <input type="radio" name="answer" value="1" class="sr-only peer" />
              <div class="flex h-full items-center gap-3 rounded-xl border-2 border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-200 font-bold">1</span>
                <span>選択肢１のテキスト</span>
              </div>
            </label>
            <label class="cursor-pointer">
              <input type="radio" name="answer" value="2" class="sr-only peer" />
              <div class="flex h-full items-center gap-3 rounded-xl border-2 border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-200 font-bold">2</span>
                <span>選択肢２のテキスト</span>
              </div>
            </label>
            <label class="cursor-pointer">
              <input type="radio" name="answer" value="3" class="sr-only peer" />
              <div class="flex h-full items-center gap-3 rounded-xl border-2 border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-200 font-bold">3</span>
                <span>選択肢3のテキスト</span>
              </div>
            </label>
            <label class="cursor-pointer">
              <input type="radio" name="answer" value="4" class="sr-only peer" />
              <div class="flex h-full items-center gap-3 rounded-xl border-2 border-slate-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-200 font-bold">4</span>
                <span>選択肢4のテキスト</span>
              </div>
            </label>
          </div>
        </div>
        <div class="mt-10 flex justify-center">
          <button type="submit" class="rounded-full bg-indigo-500 px-12 py-3 font-bold text-white shadow transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:bg-slate-300">次へ</button>
        </div>
    </div>

</x-layout>