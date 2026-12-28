<ul class="nav nav-tabs flex-wrap page-header-tabs">
                    <li class="nav-item">
                        <a class="nav-link {{$tab=='shop_overview'?'active':''}}"
                           href="{{ route('admin.vendors.view', $seller['id']) }}">{{$tab=='shop_overview'? translate('shop_overview'): translate('shop')}}</a>
                    </li>
                    @if ($seller['status']!="pending")
                        <li class="nav-item">
                            <a class="nav-link {{$tab=='order'?'active':''}}"
                               href="{{ route('admin.vendors.view',['id'=>$seller['id'], 'tab'=>'order']) }}">{{translate('order')}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{$tab=='product'?'active':''}}"
                               href="{{ route('admin.vendors.view',['id'=>$seller['id'], 'tab'=>'product']) }}">{{translate('product')}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{$tab=='clearance_sale_products'?'active':''}}"
                               href="{{ route('admin.vendors.view',['id'=>$seller['id'], 'tab'=>'clearance_sale']) }}">{{translate('clearance_sale_products')}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{$tab=='setting'?'active':''}}"
                               href="{{ route('admin.vendors.view',['id'=>$seller['id'], 'tab'=>'setting']) }}">{{translate('setting')}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{$tab=='transaction'?'active':''}}"
                               href="{{ route('admin.vendors.view',['id'=>$seller['id'], 'tab'=>'transaction']) }}">{{translate('transaction')}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{$tab=='review'?'active':''}}"
                               href="{{ route('admin.vendors.view',['id'=>$seller['id'], 'tab'=>'review']) }}">{{translate('review')}}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{$tab=='change_password'?'active':''}}"
                               href="{{ route('admin.vendors.view',['id'=>$seller['id'], 'tab'=>'change_password']) }}">{{translate('change_password')}}</a>
                        </li>
                    @endif
                </ul>