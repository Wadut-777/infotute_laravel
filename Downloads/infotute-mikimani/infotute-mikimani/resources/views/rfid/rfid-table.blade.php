<table class="table table-bordered">
    <thead class="bg-secondary text-center">
    <tr>
        <th width="auto">Sl</th>
        <th width="auto">MID</th>
        <th width="auto">Punched Date</th>
        <th width="auto">Save Date</th>
        <th width="auto">User</th>
    </tr>
    </thead>
    @php
        if ($report->currentPage() == 1) {
            $i = 1;
        } elseif ($report->currentPage() != 1) {
            $i = $report->currentPage() . '1';
        }
    @endphp
    <tbody class="text-center">

    @foreach($report as $key=>$reports)

        <tr>
            <td>{{$i}}</td>
            <td>{{$reports->MID}}</td>
            <td>{{\Carbon\Carbon::parse($reports->result_date)->format('d-m-Y H:i:s')}}</td>
            <td>{{\Carbon\Carbon::parse($reports->created_at)->format('d-m-Y H:i:s')}}</td>
            <td>
                @php $data =   \App\Services\MyHelper::getRfid($reports->RFID) @endphp
                @if($data<>null)
                    {{$data}}
                @else
                    {{$reports->RFID}}
                @endif
            </td>
        </tr>
        @php $i++; @endphp
    @endforeach
    </tbody>
</table>
<?php echo $report->links(); ?>
