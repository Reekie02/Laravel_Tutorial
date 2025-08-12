<x-layout>

    <x-header title="{{ $title }}" />

    @if ($someValue === null)
        <p class="p-5 display-5">$someValue è null</p>
    @elseif($someValue === 'qualcosa')
        <p class="p-5 display-5">$someValue è uguale a qualcosa</p>
    @else
        <p class="p-5 display-5">$someValue ha un altro valore</p>
    @endif

    <hr>

    @isset($items)
        <div class=" d-flex flex-column w-25 p-5 border rounded shadow m-auto align-items-center my-5">
            <h2>Lista degli elementi:</h2>
            <ul class=" list-unstyled">
                @foreach ($items as $item)
                    <li class=" p-2 px-4 text-center border-bottom">{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    @endisset


    <hr>


    @empty($emptyArray)
        <p class="p-5 display-5">l'array è vuoto</p>
    @else
        <p class="p-5 display-5">L'array non è vuoto</p>
    @endempty



    <hr>

    <div class=" d-flex flex-column w-25 p-5 border m-auto align-items-center my-5 rounded shadow">
        <h2>Lista Numeri:</h2>
        <ul class=" list-unstyled">
            @for ($i = 0; $i < count($numbers); $i++)
                <li class="p-2 px-4 text-center border-bottom">{{ $numbers[$i] }}</li>
            @endfor
        </ul>
    </div>

</x-layout>
