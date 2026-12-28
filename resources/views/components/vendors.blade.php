<div {{ $attributes->merge(['class' => 'p-4 border rounded-lg shadow-sm']) }}>
    <div class="text-lg">
        {{ $title }}
    </div>

    @foreach ($vendors as $vendor)
        <div class="py-2">
            <x-producer.thumbnail :shop="$vendor" />
        </div>
    @endforeach
</div>
