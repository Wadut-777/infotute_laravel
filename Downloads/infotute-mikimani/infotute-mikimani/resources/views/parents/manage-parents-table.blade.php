<table class="table table-bordered" id="parents_table">
    <thead class="bg-secondary" style="text-align: center">
        <tr>
            <th width="auto">Sl No.</th>
            <th width="auto">Unique Id</th>
            <th width="auto" class="sorting" data-sorting_type="asc" data-column_name="father_name"
                style="cursor: pointer">Father Name <span id="father_name_icon"></span></th>
            <th width="auto" class="sorting" data-sorting_type="asc" data-column_name="mother_name"
                style="cursor: pointer">Mother Name <span id="mother_name_icon"></span></th>
            <th width="auto" class="sorting" data-sorting_type="asc" data-column_name="mobile"
                style="cursor: pointer">Mobile <span id="mobile_icon"></span></th>
            <th width="auto" class="sorting" data-sorting_type="asc" data-column_name="email"
                style="cursor: pointer">Email <span id="email_icon"></span></th>
            <th width="auto">Students</th>
            <th width="auto">Status</th>
            <th width="auto">Action</th>
        </tr>
    </thead>
    @php
        if ($data->currentPage() == 1) {
            $i = 1;
        } elseif ($data->currentPage() != 1) {
            $i = $data->currentPage() . '1';
        }
    @endphp

    <tbody style="text-align: center">
        @foreach ($data as $row)
            <tr>
                <td>{{ $i }}</td>
                <td>{{ $row->unique_id }}</td>
                <td>{{ $row->father_name }}</td>
                <td>{{ $row->mother_name }}</td>
                <td>{{ $row->mobile }}</td>
                <td>{{ $row->email }}</td>
                <td>{{ $row->students }}</td>
                <td>
                    <span data-parent="{{ $row->unique_id }}" id="user{{ $row->unique_id }}" @if($row->status=="active") class="badge badge-pill badge-success clsParent" @else class="badge badge-pill badge-danger clsParent" @endif>{{ $row->status }}</span>
                </td>
                <td>
                    <a class="tooltip-toggle" data-tooltip="View" href="{{ route('parents-detail', $row->id) }}">
                        {{-- <i class="fa fa-info" style="color: #00C853;font-size: 16px" aria-hidden="true"></i> --}}
                        <i class="glyphicon glyphicon-eye-open" style="color: #1bafec;"></i>
                    </a>

                    @can('parent-write')
                        @if (!in_array('parent-write', \Illuminate\Support\Facades\Session::get('block_permissions')))
                            @if ($row->students == null)
                            <button type="button" class="btn btn-danger" style="line-height:0; margin:0;" onclick="deleteParent({{ $row->id }})"><i class="fa fa-trash" style="font-size: 16px;"></i></button>
                                {{-- <i class="fa fa-trash-o" aria-hidden="true" style="color: #d50000;font-size: 16px"
                                    onclick="deleteParent({{ $row->id }})"></i> --}}
                            @endif
                        @endif
                    @endcan
                    {{-- <button type="button" class="btn btn-primary" style="line-height:0; margin:0;"><i class="fa fa-eye" style="font-size: 16px;"></i></button>
                    <button type="button" class="btn btn-danger" style="line-height:0; margin:0;"><i class="fa fa-trash" style="font-size: 16px;"></i></button> --}}

            </tr>
            @php $i++; @endphp
        @endforeach

    </tbody>

</table>

{!! $data->links() !!}
