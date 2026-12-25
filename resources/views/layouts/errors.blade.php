@if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">

        <div class="flex items-center gap-2 mb-2">
            <h3 class="text-sm font-semibold text-red-800">
                Please fix the following errors:
            </h3>
        </div>

        <ul class="list-disc list-inside space-y-1 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif
