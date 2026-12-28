<div class="modal fade {{ $class ?? '' }}" id="{{ $id }}" tabindex="-1" role="dialog"
     aria-labelledby="{{ $id }}-label">
    <div class="modal-dialog modal-dialog-centered {{ $size ?? '' }}" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $id }}">{{ $title }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div id="{{ $id }}-body" class="modal-body">
                {{ $body }}
            </div>
            @isset($footer)
                <div class="modal-footer">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>


<style>
    .modal {
        background: rgba(0, 0, 0, 0.7);
        /* since sticky navbar is using 1030 */
        z-index: 1031;
    }

    .modal-backdrop {
        display: none;
    }
</style>

@push('script')

    @isset($script)
        {{ $script }}
    @endisset
@endpush
