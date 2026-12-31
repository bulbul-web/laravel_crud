@extends('layouts.admin')

@section('title', 'Channel')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Channel Management</h3>

        <button class="btn btn-primary" onclick="openChannelModal()">
            + Add Channel
        </button>
    </div>

    @if(!empty($apiError))
        <div class="alert alert-danger">
            {{ $apiError }}
        </div>
    @endif

    <div id="alertBox"></div>

    <div class="row" id="channelContainer">
        <div class="col-12 text-center py-5">
            Loading channels...
        </div>
    </div>

</div>


<!-- Channel Modal -->

<div class="modal fade" id="channelModal" tabindex="-1">
    <div class="modal-dialog">

        <div class="modal-content">

            <form id="channelForm">

                <div class="modal-header">
                    <h5 class="modal-title" id="channelModalTitle">
                        Add Channel
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="channelId">

                    <div class="mb-3">
                        <label class="form-label">Channel Name</label>

                        <input type="text" id="channelName"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>

                        <select id="categoryId"
                            class="form-select" required>

                            <option value="">Select Category</option>

                            @foreach($categories as $category)
                                @if($category['is_active'] == 1)
                                    <option value="{{ $category['id'] }}">
                                        {{ $category['name'] }}
                                    </option>
                                @endif
                            @endforeach

                        </select>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Save Channel
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>


<!-- Server Modal -->

<div class="modal fade" id="serverModal" tabindex="-1">
    <div class="modal-dialog">

        <div class="modal-content">

            <form id="serverForm">

                <div class="modal-header">
                    <h5 class="modal-title">Add Server</h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="serverId">
                    <input type="hidden" id="serverChannelId">

                    <div class="mb-3">
                        <label class="form-label">Server Name</label>

                        <input type="text" id="serverName"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Server URL</label>

                        <input type="url" id="serverUrl"
                            class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Save Server
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>


@endsection

@push('scripts')

<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
    window.channelConfig = {
        dataUrl: "{{ route('admin.channels.data') }}",
        storeUrl: "{{ route('admin.channels.store') }}",
        baseUrl: "{{ url('/admin') }}",
        csrf: "{{ csrf_token() }}"
    };
</script>

<script src="{{ asset('js/channel-management.js') }}"></script>

@endpush
