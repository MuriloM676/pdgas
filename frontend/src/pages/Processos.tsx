import { Plus, Search, FolderOpen } from 'lucide-react'

export default function Processos() {
  return (
    <div>
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-2xl font-bold text-gray-900">Processos</h1>
        <button className="btn btn-primary flex items-center space-x-2">
          <Plus className="h-5 w-5" />
          <span>Novo Processo</span>
        </button>
      </div>

      <div className="card mb-6">
        <div className="flex items-center space-x-4">
          <div className="flex-1">
            <div className="relative">
              <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
              <input
                type="text"
                placeholder="Buscar por número ou assunto..."
                className="input pl-10"
              />
            </div>
          </div>
          <select className="input w-48">
            <option value="">Todos os status</option>
            <option value="aberto">Aberto</option>
            <option value="em_analise">Em Análise</option>
            <option value="concluido">Concluído</option>
          </select>
          <button className="btn btn-secondary">Filtros</button>
        </div>
      </div>

      <div className="card">
        <div className="text-center py-12">
          <FolderOpen className="h-12 w-12 text-gray-400 mx-auto mb-4" />
          <p className="text-gray-600">Nenhum processo encontrado</p>
          <p className="text-sm text-gray-500 mt-2">
            Clique em "Novo Processo" para criar um
          </p>
        </div>
      </div>
    </div>
  )
}
