@if ($paginator->total() > 0)
    <div class="flex flex-col gap-3 border-t border-slate-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
        <p class="text-sm text-slate-600" role="status">
            Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }} resultados
        </p>
        @if ($paginator->hasPages())
            <nav aria-label="Paginación" class="flex flex-wrap items-center gap-1 text-sm">
                @if ($paginator->onFirstPage())
                    <span class="rounded-lg border border-slate-200 px-3 py-2 text-slate-400" aria-disabled="true">Anterior</span>
                @else
                    <a class="rounded-lg border border-slate-300 px-3 py-2 text-slate-700 hover:bg-slate-50" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
                @endif
                <span class="px-2 text-slate-600">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
                @if ($paginator->hasMorePages())
                    <a class="rounded-lg border border-slate-300 px-3 py-2 text-slate-700 hover:bg-slate-50" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente</a>
                @else
                    <span class="rounded-lg border border-slate-200 px-3 py-2 text-slate-400" aria-disabled="true">Siguiente</span>
                @endif
            </nav>
        @endif
    </div>
@else
    <p class="border-t border-slate-200 px-4 py-4 text-sm text-slate-500 sm:px-5">Mostrando 0 de 0 resultados</p>
@endif
