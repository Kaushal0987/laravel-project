<x-layout>
    <h2>Applicant info</h2>

    @if($greeting == "hello")
        <p>Hi from inside the if statement</p>
    @endif

    <p>{{ $greeting }}</p>

    <ul>
        {{-- <li>
            <a href="/applicant/{{$info[0]["id"]}}">
                {{$info[0]["name"]}}
            </a>
        </li>
    </ul>
    <ul>
        <li>
            <a href="/applicant/{{$info[1]["id"]}}">
                {{$info[1]["name"]}}
            </a>
        </li> --}}

        @foreach($info as $info)
            <li>
                {{-- <p>{{ $info['name'] }}</p>
                <a href="/applicant/{{ $info['id'] }}">View Details</a> --}}
                <x-card href="/applicant/{{ $info['id'] }}" :highlight="$info['skill'] > 70">
                    <h3>{{ $info['name'] }}</h3>
                </x-card>
            </li>
        @endforeach
    </ul>
</x-layout>