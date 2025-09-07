<x-layout>
    <x-slot:heading>
        Jobs List
    </x-slot:heading>
    <h1>
        <ul>
            @foreach ($jobs as $job)
                <a href="/jobs/{{$job['id']}}" class='text-blue-500 hover:underline'>
                     <strong>{{$job['title']}} : {{$job['salary']}}.<br></strong> 
                </a>
                   
            @endforeach
        </ul>
       
    </h1>    
</x-layout>