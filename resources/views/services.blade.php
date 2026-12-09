@extends('layouts/app')

@section('content')
<div>
    <a href="os/adicionar" class="button btn btn-mini btn-success">
        <span class="button__icon"><i class='bx bx-plus-circle'></i></span><span class="button__text2">
            Orçamento
        </span>
    </a>
    <div class="widget-box">

        <div class="widget-title">
            <ul class="nav nav-tabs">
                <li><a data-toggle="tab" href="#tab1">Orçamentos</a></li> <!-- class="active" -->
                <li><a data-toggle="tab" href="#tab2">Serviços</a></li>
            </ul>
        </div>

        <div class="widget-content tab-content">
            <div id="tab1" class="tab-pane active">
                <div class="accordion" id="collapse-group">

                    <div class="accordion-group widget-box">
                        <div class="accordion-heading">
                            <div class="widget-title">
                                <a data-parent="#collapse-group" href="#collapseGOne" data-toggle="collapse">
                                    <span><i class='bx bx-receipt icon-cli'></i></span>
                                    <h5>Orçamentos</h5>
                                </a>
                            </div>
                        </div>
                        <div> <!-- class="collapse in accordion-body" id="collapseGOne" -->
                            <div class="widget-content">
                                <table class="table table-bordered ">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nome</th>
                                            <th>Status</th>
                                            <th>Data Avaliação</th>
                                            <th>Avaliação</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($infoOsOrcamentos->count() > 0)
                                        @foreach($infoOsOrcamentos as $r)
                                        <tr>
                                            <td>{{ $r->id }}</td>
                                            <td>{{ $r->cliente_id }}</td>
                                            <td>{{ $r->status_os_id }}</td>
                                            <td>{{ $r->data_avaliacao }}</td>
                                            <td>{{ $r->avaliacao }}</td>

                                            <td>
                                                <a href="{{ 'os/visualizar/'. $r->id }}" class="btn-nwe" title="Ver mais detalhes"><i class="bx bx-show bx-xs"></i></a>
                                                <a href="{{ 'os/editar/'. $r->id }}" class="btn-nwe5" title="Editar"><i class="bx bx-edit bx-xs"></i></a>
                                                <a href="{{ 'os/imprimirOs/'. $r->id }}" class="btn-nwe3" title="Imprimir OS"><i class="fas fa-print"></i></a>
                                                <a href="{{ 'os/entregaOs/'. $r->id }}" class="btn-nwe3" title="Imprimir OS"><i class="fas fa-folder"></i></a>
                                            </td>

                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="6">Nenhuma Orçamento Cadastrada</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!--Tab 2-->
            <div id="tab2" class="tab-pane">
                <div class="accordion" id="collapse-group">

                    <div class="accordion-group widget-box">
                        <div class="accordion-heading">
                            <div class="widget-title">
                                <a data-parent="#collapse-group" href="#collapseGOne" data-toggle="collapse">
                                    <span><i class='bx bx-receipt icon-cli'></i></span>
                                    <h5>Serviços</h5>
                                </a>
                            </div>
                        </div>
                        <div> <!-- class="collapse in accordion-body" id="collapseGOne" -->
                            <div class="widget-content">
                                <table class="table table-bordered ">
                                    <thead>
                                        <tr>
                                            <th>N°</th>
                                            <th>Nome</th>
                                            <th>Status</th>
                                            <th>Data Avaliação</th>
                                            <th>Avaliação</th>
                                            <th>Valor</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($infoOsServices->count() > 0)
                                        @foreach($infoOsServices as $r)
                                        <tr>
                                            <td>{{ $r->id }}</td>
                                            <td>{{ $r->cliente_id }}</td>
                                            <td>{{ $r->status_os_id }}</td>
                                            <td>{{ $r->data_avaliacao }}</td>
                                            <td>{{ $r->avaliacao }}</td>
                                            <td>R$ {{ $r-> valor_os}}</td>

                                            <td>
                                                <a href="{{ 'os/visualizar/'. $r->id }}" class="btn-nwe" title="Ver mais detalhes"><i class="bx bx-show bx-xs"></i></a>
                                                <a href="{{ 'os/editar/'. $r->id }}" class="btn-nwe5" title="Editar"><i class="bx bx-edit bx-xs"></i></a>
                                                <a href="{{ 'os/imprimirOs/'. $r->id }}" class="btn-nwe3" title="Imprimir OS"><i class="fas fa-print"></i></a>
                                                <a href="{{ 'os/entregaOs/'. $r->id }}" class="btn-nwe3" title="Imprimir OS"><i class="fas fa-folder"></i></a>
                                            </td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="6">Nenhuma OS Cadastrada</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <a title="Voltar" class="button btn btn-mini btn-warning" href="/dashboard">
            <span class="button__icon"><i class="bx bx-undo"></i></span><span class="button__text2">Voltar</span></a>
    </div>
</div>
@endsection