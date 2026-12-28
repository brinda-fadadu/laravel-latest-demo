@if ($transaction->subject()->exists())
    @if ($transaction->subject_type === 'App\Models\Order')
        <a
           href="{{ route($userType . '.orders.details', $transaction->subject?->id) }}">Order
            # {{ $transaction->subject?->id }}</a>
    @endif

    @if ($transaction->subject_type === 'App\Models\Product')
        @if (auth('admin')->check())
            <a
               href="{{ route($userType . '.products.view', ['addedBy' => $transaction->subject?->added_by, 'id' => $transaction->subject?->id]) }}">Product
                # {{ $transaction->subject?->id }}</a>
        @else
            <a
               href="{{ route($userType . '.products.view', $transaction->subject?->id) }}">Product
                # {{ $transaction->subject?->id }}</a>
        @endif
    @endif
@endif
