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
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mt-5">
                        <a
                            href="#"
                            class="flex flex-col items-center bg-neutral-primary-soft border-default rounded-base shadow-xs md:flex-row text-white justify-between"
                        >
                            <div class="flex flex-col justify-between leading-normal p-10">
                                <h5 class="mb-2 text-2xl font-bold tracking-tight text-heading">
                                    {{ $post->title }}
                                </h5>
                                <p class="mb-6 text-body">
                                    {{ Str::limit($post->content, 150) }}
                                </p>
                                <div>
                                    <button
                                        type="button"
                                        class="inline-flex items-center w-auto text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none bg-blue-600 border-0 rounded-xl"
                                    >
                                        Read more
                                        <svg
                                            class="w-4 h-4 ms-1.5 rtl:rotate-180 -me-0.5"
                                            aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="24"
                                            height="24"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke="currentColor"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 12H5m14 0-4 4m4-4-4-4"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <img
                                class="object-cover w-full rounded-base h-64 md:h-auto md:w-64 mb-4 md:mb-0"
                                src="https://flowbite.com/docs/images/blog/image-4.jpg"
                                alt=""
                            />
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $posts->links() }}</div>
        </div>
    </div>
</x-app-layout>
