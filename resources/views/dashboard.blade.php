<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-3 text-gray-900 dark:text-gray-100 flex justify-center">
                    <ul class="flex flex-wrap text-sm font-medium text-center text-body">
                        <li class="me-2">
                            <a
                                href="#"
                                class="inline-block px-4 py-2.5 text-white bg-brand rounded-base bg-blue-600 rounded-xl"
                                aria-current="page"
                            >
                                All
                            </a>
                        </li>
                        @foreach ($categories as $category)
                            <li class="me-2">
                                <a
                                    href="#"
                                    class="inline-block px-4 py-3 rounded-base hover:text-heading hover:bg-neutral-secondary-soft"
                                >
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div>
                @foreach ($posts as $post)
                    <x-post :post="$post" />
                @endforeach
            </div>

            <div class="mt-6">{{ $posts->links() }}</div>
        </div>
    </div>
</x-app-layout>
