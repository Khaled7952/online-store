<div class="btn-group">

    <a href="{{ route('dashboard.returnOrders.edit', $row->id) }}"
       class="btn btn-primary btn-sm"
       title="{{ __('dashboard.edit') }}">
        <i class="fa fa-edit"></i>
    </a>

    <button class="btn btn-warning btn-sm"
            title="{{ __('dashboard.assign_products') }}"
            data-toggle="modal"
            data-target="#assignProductsModal{{ $row->id }}">
        <i class="fa fa-box"></i>
    </button>

    <form method="POST"
          action="{{ route('dashboard.returnOrders.destroy', $row->id) }}"
          onsubmit="return confirm('{{ __('dashboard.are_you_sure') }}')"
          style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="btn btn-danger btn-sm"
                title="{{ __('dashboard.delete') }}">
            <i class="fa fa-trash"></i>
        </button>
    </form>

</div>

@php
    $contactProducts = collect($row->complaint->products ?? []);
    $assigned = collect($row->products ?? []);

    $products = $contactProducts->map(function($p) use ($assigned) {
        $found = $assigned->firstWhere('product_id', $p['product_id']);
        return [
            'product_id'  => $p['product_id'],
            'name'        => $p['name'],
            'ordered_qty' => $p['ordered_qty'],
            'return_qty'  => $found['return_qty'] ?? 0,
            'status'      => $found['status'] ?? 'pending',
            'selected'    => $found ? 1 : 0,
        ];
    });
@endphp

<div class="modal fade" id="assignProductsModal{{ $row->id }}">
    <div class="modal-dialog modal-xl">
        <div class="modal-content p-4">

            <h4 class="mb-3">{{ __('dashboard.assign_products') }}</h4>

            <form method="POST" action="{{ route('dashboard.returnOrders.updateProducts', $row->id) }}">
                @csrf

                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>{{ __('dashboard.select') }}</th>
                            <th>{{ __('dashboard.product_name') }}</th>
                            <th>{{ __('dashboard.return_qty') }}</th>
                            {{-- <th>{{ __('dashboard.status') }}</th> --}}
                        </tr>
                    </thead>

                    <tbody>
                    @foreach ($products as $index => $p)
                        <tr>
                            <td>
                                <input type="checkbox"
                                       name="products[{{ $index }}][selected]"
                                       value="1"
                                       @checked($p['selected'])>
                            </td>

                            <td>{{ $p['name'] }}</td>

                            <td>
                                <input type="number"
                                       name="products[{{ $index }}][return_qty]"
                                       class="form-control"
                                       min="0"
                                       max="{{ $p['ordered_qty'] }}"
                                       value="{{ $p['return_qty'] }}">
                            </td>

                            {{-- <td>
                                <select name="products[{{ $index }}][status]" class="form-control">
                                    <option value="pending" @selected($p['status']=='pending')>
                                        {{ __('dashboard.pending') }}
                                    </option>
                                    <option value="return_to_stock" @selected($p['status']=='return_to_stock')>
                                        {{ __('dashboard.return_to_stock') }}
                                    </option>
                                    <option value="damaged" @selected($p['status']=='damaged')>
                                        {{ __('dashboard.damaged') }}
                                    </option>
                                </select>
                            </td> --}}

                            <input type="hidden" name="products[{{ $index }}][product_id]" value="{{ $p['product_id'] }}">
                            <input type="hidden" name="products[{{ $index }}][name]" value="{{ $p['name'] }}">
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <button type="submit" class="btn btn-primary mt-3">
                    {{ __('dashboard.save') }}
                </button>

            </form>
        </div>
    </div>
</div>

<style>
    #assignProductsModal{{ $row->id }} table th,
    #assignProductsModal{{ $row->id }} table td {
        color: #000 !important;
        font-weight: 600;
    }

    #assignProductsModal{{ $row->id }} .table thead th {
        background: #f8f9fa !important;
        color: #000 !important;
        text-align: center;
    }

    #assignProductsModal{{ $row->id }} .table tbody td {
        background: #ffffff !important;
    }
</style>
