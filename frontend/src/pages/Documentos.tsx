import { Upload, Search, File } from 'lucide-react'

export default function Documentos() {
  return (
    <div>
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-2xl font-bold text-gray-900">Documentos</h1>
        <button className="btn btn-primary flex items-center space-x-2">
          <Upload className="h-5 w-5" />
          <span>Upload de Documento</span>
        </button>
      </div>

      <div className="card mb-6">
        <div className="flex items-center space-x-4">
          <div className="flex-1">
            <div className="relative">
              <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
              <input
                type="text"
                placeholder="Buscar documentos..."
                className="input pl-10"
              />
            </div>
          </div>
          <select className="input w-48">
            <option value="">Todos os tipos</option>
            <option value="OFICIO">Ofício</option>
            <option value="MEMORANDO">Memorando</option>
            <option value="DESPACHO">Despacho</option>
          </select>
          <button className="btn btn-secondary">Filtros</button>
        </div>
      </div>

      <div className="card">
        <div className="text-center py-12">
          <File className="h-12 w-12 text-gray-400 mx-auto mb-4" />
          <p className="text-gray-600">Nenhum documento encontrado</p>
          <p className="text-sm text-gray-500 mt-2">
            Faça upload de um documento para começar
          </p>
        </div>
      </div>
    </div>
  )
}
