<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <x-tabs />
            <div>
                @forelse ([] as $post)
                    <x-post :post="$post" />
                @empty
                    <div class="text-center text-gray-400 h-full text-xl my-40">No posts available.</div>
                @endforelse
            </div>

            <div class="mt-6">{{ $posts->links() }}</div>
        </div>
    </div>
</x-app-layout>
