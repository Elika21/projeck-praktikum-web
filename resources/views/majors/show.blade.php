<x-default-layout title="Major" section_title="Major details">
    <div class="grid grid-cols-3">
        <div class="bg-white border border-zinc-300 shadow col-span-3 md:col-span-2 p-6 flex flex-col gap-6">
            
            <div class="grid sm:grid-cols-2 gap-6">
                <div class="flex flex-col gap-1">
                    <label class="text-zinc-500 text-sm">Major Name</label>
                    <div class="font-semibold text-lg">{{ $major->name }}</div>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-zinc-500 text-sm">Major Code</label>
                    <div class="font-semibold text-lg">{{ $major->code }}</div>
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-zinc-500 text-sm">Description</label>
                <div class="text-zinc-700 bg-slate-50 p-4 border border-zinc-200">
                    {{ $major->description ?: 'No description provided.' }}
                </div>
            </div>

            <div class="mt-6 border-t pt-4">
    <form action="{{ route('majors.insight', $major->id) }}" method="POST">
        @csrf
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
            ✨ Generate Major Insights
        </button>
    </form>
</div>
        </div>
    </div>
</x-default-layout>