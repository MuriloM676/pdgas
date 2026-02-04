import { FileText, FolderOpen, File, Clock } from 'lucide-react'

export default function Dashboard() {
  const stats = [
    {
      name: 'Protocolos Abertos',
      value: '24',
      icon: FileText,
      color: 'bg-blue-500',
    },
    {
      name: 'Processos em Andamento',
      value: '18',
      icon: FolderOpen,
      color: 'bg-green-500',
    },
    {
      name: 'Documentos Pendentes',
      value: '7',
      icon: File,
      color: 'bg-yellow-500',
    },
    {
      name: 'Prazos Vencendo',
      value: '3',
      icon: Clock,
      color: 'bg-red-500',
    },
  ]

  return (
    <div>
      <h1 className="text-2xl font-bold text-gray-900 mb-6">Dashboard</h1>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {stats.map((stat) => {
          const Icon = stat.icon
          return (
            <div key={stat.name} className="card">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-gray-600">{stat.name}</p>
                  <p className="text-3xl font-bold text-gray-900 mt-2">
                    {stat.value}
                  </p>
                </div>
                <div className={`${stat.color} p-3 rounded-lg`}>
                  <Icon className="h-6 w-6 text-white" />
                </div>
              </div>
            </div>
          )
        })}
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div className="card">
          <h2 className="text-lg font-semibold text-gray-900 mb-4">
            Processos Recentes
          </h2>
          <div className="space-y-3">
            <p className="text-sm text-gray-500">Nenhum processo recente</p>
          </div>
        </div>

        <div className="card">
          <h2 className="text-lg font-semibold text-gray-900 mb-4">
            Assinaturas Pendentes
          </h2>
          <div className="space-y-3">
            <p className="text-sm text-gray-500">
              Nenhuma assinatura pendente
            </p>
          </div>
        </div>
      </div>
    </div>
  )
}
