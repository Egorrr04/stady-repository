@props(['job'])
<x-panel class="  ">
    <div class="">
        <x-employer-logo :employer="$job->employer"></x-employer-logo>
    </div>
    <div class="flex-1 flex flex-col justify-between">
        <a class="self-start text-sm text-gray-600 ">{{$job->employer->name}}</a>
        <h3 class="font-bold text-xl mt-3 group-hover:text-blue-600 transition-colors duration-300"> <a href="{{ $job->url }}" target="_blank">{{$job->title}}</a></h3>
        <p class="text-sm text-gray-400 mt-auto">{{ $job->salary }}</p>

    </div>
    <div class="">
        <div class="">
            @foreach ($job->tags as $tag)
                <x-tag :$tag size="small">Backend</x-tag>
            @endforeach
        </div>
    </div>

</x-panel>
<!--p-4 bg-red-50/5 rounded-xl flex gap-x-6 border border-transparent hover:border-blue-600 group transition-colors duration-600  -->

<!-- <div class="p-4 bg-red-50/5 rounded-xl flex flex-col text-center border border-transparent hover:border-blue-600 group transition-colors duration-300">
 -->