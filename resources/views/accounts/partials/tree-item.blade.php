<li class="coa-item">
    <div class="coa-item-content">
        <div class="coa-item-info">
            <span class="coa-item-code">{{ $account->code }}</span>
            <span class="coa-item-name">{{ $account->name }}</span>
            @if($account->subtype)
                <span class="coa-item-subtype">({{ $account->subtype }})</span>
            @endif
        </div>
    </div>
    @if($account->descendants->count() > 0)
        <ul>
            @foreach($account->descendants as $child)
                @include('accounts.partials.tree-item', ['account' => $child])
            @endforeach
        </ul>
    @endif
</li>