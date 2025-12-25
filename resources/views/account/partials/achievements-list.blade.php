@if(isset($history) && $history->count() > 0)
    @foreach ($history as $historyItem)
        
    @endforeach

    @if($history->hasPages())
    <div class="pagination-wrapper" style="margin-top: 20px; text-align: center;">
        {{ $history->links('vendor.pagination.ajax-pagination') }}
    </div>
    @endif
@else
    <div class="no-achievements" style="text-align: center; padding: 20px; color: #666;">
        <p>У вас пока нет зачисленных достижений</p>
    </div>
@endif 