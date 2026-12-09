@props(['id', 'name', 'resource', 'action', 'blockedReason' => null, 'ajax' => false, 'deleteNote' => null])

<div class="modal" id="{{ $id }}" data-modal>
    <div class="modal-backdrop" data-modal-close></div>
    <section class="modal-content modal-small confirm-dialog-content" aria-describedby="{{ $id }}-description">
        <div class="modal-head">
            <h2>{{ $blockedReason ? 'Penghapusan terkunci' : 'Hapus '.$resource.'?' }}</h2>
            <button type="button" class="modal-close" data-modal-close aria-label="Tutup dialog"><x-icon name="close" /></button>
        </div>
        @if($blockedReason)
            <p id="{{ $id }}-description"><strong>{{ $name }}</strong> {{ $blockedReason }}</p>
            <div class="modal-form-actions">
                <button type="button" class="btn btn-secondary" data-modal-close data-initial-focus>Tutup</button>
            </div>
        @else
            <p id="{{ $id }}-description"><strong>{{ $name }}</strong> akan dihapus{{ $deleteNote ? ' '.$deleteNote : '' }}. Tindakan ini tidak dapat dibatalkan.</p>
            <form method="POST" action="{{ $action }}" class="modal-form-actions" @if($ajax) data-admin-ajax @else data-loading-form @endif>
                @csrf @method('DELETE')
                <button type="button" class="btn btn-secondary" data-modal-close data-initial-focus>Batal</button>
                <button type="submit" class="btn btn-danger"><x-icon name="trash" />Hapus {{ $resource }}</button>
            </form>
        @endif
    </section>
</div>
