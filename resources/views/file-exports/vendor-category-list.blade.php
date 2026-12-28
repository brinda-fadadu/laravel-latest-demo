<html>
<table>
    <thead>
    <tr>
        <th style="font-size: 18px">{{translate('Vendor_Category_List')}}</th>
    </tr>
    <tr>
        <th>{{ translate('Vendor_Category_Analytics').' '.'-' }}</th>
        <th></th>
        <th>
            {{translate('total_vendor_categories').' '.'-'.' '.count($data['categories'])}}
        </th>
    </tr>
    <tr>
        <th>{{translate('search_Criteria')}}-</th>
        <th></th>
        <th>{{translate('search_Bar_Content').' '.'-'.' '.$data['search'] ?? 'N/A'}}</th>
    </tr>
    <tr>
        <td>{{translate('ID')}}</td>
        <td>{{translate('Name')}}</td>
        <td>{{translate('Description')}}</td>
        <td>{{translate('Primary_Metric')}}</td>
        <td>{{translate('Secondary_Metric')}}</td>
    </tr>
    @foreach ($data['categories'] as $key=>$item)
        <tr>
            <td>{{$item['id']}}</td>
            <td>{{$item['name']}}</td>
            <td>{{$item['description']}}</td>
            <td>{{$item['primary_metric']}}</td>
            <td>{{$item['secondary_metric']}}</td>
        </tr>
    @endforeach
    </thead>
</table>
</html>
