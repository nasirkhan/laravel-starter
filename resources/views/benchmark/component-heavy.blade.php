{{-- Benchmark view: 6 real Cube components × 5 blocks = 30 component renders per pass. --}}
@for ($i = 0; $i < 5; $i++)
    <div class="mb-4">
        <x-cube::label for="field_{{ $i }}" value="Field {{ $i }}" />
        <x-cube::input name="field_{{ $i }}" placeholder="Enter value {{ $i }}" />
        <x-cube::button>Submit {{ $i }}</x-cube::button>
        <x-cube::badge text="Tag {{ $i }}" />
        <x-cube::alert :dismissible="false">Info message {{ $i }}</x-cube::alert>
        <x-cube::card name="Card {{ $i }}" url="/test">
            Content for card {{ $i }}
        </x-cube::card>
    </div>
@endfor
