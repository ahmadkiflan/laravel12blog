<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xs sm:rounded-lg">
                <div class="p-6 text-gray-900">


                    <main class="pt-8 pb-16 lg:pt-16 lg:pb-24 bg-white dark:bg-gray-900 antialiased">
                        <div class="flex justify-between px-4 mx-auto max-w-7xl ">
                            <article
                                class="mx-auto w-full max-w-4xl format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
                                <header class="mb-4 lg:mb-6 not-format">
                                    <a href="{{ route('dashboard') }}"
                                        class="font-medium text-sm mb-5 text-blue-500 hover:underline">&laquo;
                                        Back to
                                        all posts
                                    </a>

                                    <address class="flex items-center mb-6 not-italic mt-4">
                                        <div
                                            class="inline-flex items-center mr-3 text-sm text-gray-900 dark:text-white">
                                            <img class="mr-4 w-16 h-16 rounded-full"
                                                src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/default-avatar.jpeg') }}"
                                                alt="{{ $post->author->name }}">
                                            <div>
                                                <a href="{{ route('posts') }}?author={{ $post->author->username }}"
                                                    rel="author"
                                                    class="text-xl font-bold text-gray-900 dark:text-white block">{{ $post->author->name }}</a>
                                                <span
                                                    class="{{ $post->category->color }}  text-gray-800 text-xs font-medium items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800 block my-1">
                                                    <a href="{{ route('posts') }}?category={{ $post->category->slug }}"
                                                        class="hover:underline text-gray-700">{{ $post->category->name }}
                                                    </a>
                                                </span>
                                                <p class="text-base text-gray-500 dark:text-gray-400">
                                                    {{ $post->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </address>
                                    <h1
                                        class="mb-4 text-3xl font-extrabold leading-tight text-gray-900 lg:mb-6 lg:text-4xl dark:text-white">
                                        {{ $post['title'] }}</h1>
                                </header>
                                <p>{!! $post['body'] !!}</p>
                                <div class="flex gap-2 items-center">
                                    <div class="flex items-center space-x-3 sm:space-x-4">
                                        <a href="{{ route('dashboard.post.edit', $post->slug) }}"
                                            class="text-white inline-flex items-center cursor-pointer bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                            <svg aria-hidden="true" class="mr-1 -ml-1 w-5 h-5" fill="currentColor"
                                                viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd"
                                                    d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Edit
                                        </a>

                                    </div>
                                </div>
                            </article>
                        </div>
                    </main>


                </div>
            </div>
        </div>
    </div>
</x-app-layout>
