@foreach(['formModal'=>'Details','confirmModal'=>'Confirm','alertModal'=>'Notice'] as $id=>$heading)
    @php($isForm = $id === 'formModal')
    <dialog class="harvest-dialog {{ $isForm ? 'form-dialog' : 'notice-dialog' }}" id="{{ $id }}" aria-labelledby="{{ $id }}Title" @unless($isForm) aria-describedby="{{ $id }}Message" @endunless>
        <div class="modal-content">
            @if($isForm)
                <header class="modal-header">
                    <h2 class="modal-title" id="{{ $id }}Title">{{ $heading }}</h2>
                    <button type="button" class="btn dialog-close" data-close-dialog aria-label="Close"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                </header>
                <div class="modal-body" data-modal-body></div>
            @else
                <button type="button" class="btn dialog-close" data-close-dialog aria-label="Close"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                <div class="notice-heading">
                    <i class="notice-icon notice-info bi bi-info-circle" data-notice-icon aria-hidden="true"></i>
                    <h2 class="modal-title" id="{{ $id }}Title">{{ $heading }}</h2>
                </div>
                <div class="modal-body" data-modal-body><p class="notice-message" id="{{ $id }}Message" aria-live="polite"></p></div>
                <footer class="modal-footer">
                    @if($id === 'confirmModal')<button type="button" class="btn btn-light" data-close-dialog autofocus>Cancel</button>@endif
                    <button type="button" class="btn btn-primary" data-modal-action>{{ $id === 'confirmModal' ? 'Confirm' : 'OK' }}</button>
                </footer>
            @endif
        </div>
    </dialog>
@endforeach
