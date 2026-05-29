@include('crud::chips.general', [
    'heading' => [
        'content' => $entry->name,
        'href' => backpack_url("dress/{$entry->id}/show"),
    ],
    'image' => [
        'content' => $entry->image ? Storage::url($entry->image) : asset('images/default-dress.jpg'),
    ],
    'details' => [
        [
            'icon' => 'la la-hashtag',
            'content' => $entry->code,
        ],
        [
            'icon' => 'la la-box',
            'content' => "Stock: {$entry->stock} | Size: " . strtoupper($entry->size),
        ]
    ]
])
