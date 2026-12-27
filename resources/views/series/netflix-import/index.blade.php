<x-layouts.app title="Import Netflix history">

    <div class="nf-import-upload">
        <h1 class="nf-import-upload__title">Import Netflix viewing history</h1>
        <p class="nf-import-upload__desc">
            Upload your Netflix viewing history XLSX file. Each row will be matched against
            your series library. You can review and select which entries to actually import
            before anything is saved.
        </p>
        <p class="nf-import-upload__hint">
            Download your history via <strong>Netflix → Account → View watching activity → Download all</strong>.
        </p>

        <form method="POST" action="{{ route('series.netflix-import.store') }}" enctype="multipart/form-data" class="nf-import-upload__form">
            @csrf
            <div class="nf-import-upload__field">
                <label for="nf-file" class="nf-import-upload__label">XLSX file</label>
                <input
                    type="file"
                    id="nf-file"
                    name="file"
                    accept=".xlsx,.xls"
                    class="nf-import-upload__input"
                    required
                >
                @error('file')
                    <span class="nf-import-upload__error">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn--primary">Parse file</button>
        </form>
    </div>

</x-layouts.app>
