<?php

namespace App\Models;

use CodeIgniter\Model;

class DenunciaModel extends Model
{
    /** Cantidad mínima de denuncias para habilitar la eliminación desde administración */
    public const MIN_DENUNCIAS_ELIMINAR = 5;

    public const MOTIVOS = [
        'Contenido inapropiado',
        'Posible estafa o fraude',
        'Spam o publicidad engañosa',
        'Infracción de derechos de autor',
        'Información falsa',
        'Otro',
    ];

    protected $table            = 'Denuncias';
    protected $primaryKey       = 'id_denuncia';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields    = ['id_proyecto', 'id_usuario', 'motivo', 'descripcion'];

    /** Indica si el usuario ya denunció ese proyecto */
    public function yaDenuncio(int $idProyecto, int $idUsuario): bool
    {
        if ($idUsuario <= 0) {
            return false;
        }

        return $this->where('id_proyecto', $idProyecto)
            ->where('id_usuario', $idUsuario)
            ->countAllResults() > 0;
    }

    /** Cantidad total de denuncias recibidas por un proyecto */
    public function contarDeProyecto(int $idProyecto): int
    {
        return (int) $this->where('id_proyecto', $idProyecto)->countAllResults();
    }

    /** Cantidad de proyectos que alcanzaron o superaron el umbral para ser eliminados */
    public function contarProyectosListosParaEliminar(): int
    {
        $denuncias = $this->db->prefixTable('Denuncias');
        $fila      = $this->db->query(
            "SELECT COUNT(*) AS total FROM (
                SELECT id_proyecto FROM {$denuncias} GROUP BY id_proyecto HAVING COUNT(*) >= ?
            ) t",
            [self::MIN_DENUNCIAS_ELIMINAR]
        )->getRowArray();

        return (int) ($fila['total'] ?? 0);
    }

    /**
     * Listado de proyectos con al menos una denuncia, ordenados por mayor cantidad
     * de denuncias primero, incluyendo el detalle de cada denuncia.
     */
    public function proyectosDenunciados(): array
    {
        $proyectos = $this->db->table('Denuncias d')
            ->select('p.id_proyecto, p.titulo, p.autor, p.fecha_publicacion, p.financiado_at, COUNT(d.id_denuncia) AS total_denuncias, MAX(d.created_at) AS ultima_denuncia')
            ->join('Proyectos p', 'p.id_proyecto = d.id_proyecto')
            ->groupBy('p.id_proyecto, p.titulo, p.autor, p.fecha_publicacion, p.financiado_at')
            ->orderBy('total_denuncias', 'DESC')
            ->orderBy('ultima_denuncia', 'DESC')
            ->get()
            ->getResultArray();

        if (empty($proyectos)) {
            return [];
        }

        $ids     = array_column($proyectos, 'id_proyecto');
        $detalle = $this->select('Denuncias.*, u.alias')
            ->join('Usuario u', 'u.id_usuario = Denuncias.id_usuario', 'left')
            ->whereIn('Denuncias.id_proyecto', $ids)
            ->orderBy('Denuncias.created_at', 'DESC')
            ->orderBy('Denuncias.id_denuncia', 'DESC')
            ->findAll();

        $porProyecto = [];
        foreach ($detalle as $fila) {
            $porProyecto[(int) $fila['id_proyecto']][] = $fila;
        }

        foreach ($proyectos as &$proy) {
            $proy['total_denuncias'] = (int) $proy['total_denuncias'];
            $proy['puede_eliminar']  = $proy['total_denuncias'] >= self::MIN_DENUNCIAS_ELIMINAR;
            $proy['denuncias']       = $porProyecto[(int) $proy['id_proyecto']] ?? [];
        }
        unset($proy);

        return $proyectos;
    }
}
