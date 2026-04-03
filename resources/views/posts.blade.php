<x-layouts :title="$title">
    <div class=" mx-auto max-w-7xl">

        <form class="max-w-md mx-auto mt-5 mb-10">
            @if (request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            @if (request('author'))
                <input type="hidden" name="author" value="{{ request('author') }}">
            @endif
            <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Search</label>
            <div class="relative">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="search" id="search"
                    class="block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"
                    placeholder="Search" autofocus autocomplete="off" name="search" />
                <button type="submit"
                    class="absolute end-1.5 bottom-1.5 text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Search</button>
            </div>
        </form>


        {{ $posts->links() }}

        <div class="grid gap-8 lg:grid-cols-3 md:grid-cols-2 my-5">
            @foreach ($posts as $post)
                <article
                    class=" p-6 bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-5 text-gray-500">
                        <span
                            class="{{ $post->category->color }}  text-primary-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800">
                            <a href="{{ route('posts') }}?category={{ $post->category->slug }}"
                                class="hover:underline text-gray-700">{{ $post->category->name }}
                            </a>
                        </span>
                        <span class="text-sm">{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                    <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white hover:underline"><a
                            href="{{ route('post', $post->slug) }}">{{ $post['title'] }}</a></h2>
                    <p class="mb-5 font-light text-gray-500 dark:text-gray-400">{!! Str::limit($post['body'], 100) !!}
                    </p>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-4">
                            <img src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/default-avatar.jpeg') }}"
                                alt="{{ $post->author->name }}" class="w-7 h-7 rounded-full" />
                            <span class="font-medium dark:text-white text-sm hover:underline">
                                <a href="{{ route('posts') }}?author={{ $post->author->username }}">
                                    {{ $post->author->name }}
                                </a>
                            </span>
                        </div>
                        <a href="{{ route('post', $post->slug) }}"
                            class="font-medium text-sm text-blue-500 hover:underline">Read more
                            &raquo;</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    {{ $posts->links() }}


</x-layouts>
