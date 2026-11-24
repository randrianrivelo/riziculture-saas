@props(['entetes' => [], 'vide' => null])

<div class="rz-table-wrapper">
    <table class="rz-table">
        @if (count($entetes) > 0)
            <thead>
                <tr>
                    @foreach ($entetes as $entete)
                        <th>{{ $entete }}</th>
                    @endforeach
                </tr>
            </thead>
        @endif
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>