<?php
/**
 * KAIRÓS VENTURES - REPOSITÓRIO DE LEADS MULTI-TENANT (OOP)
 * -----------------------------------------------------------------------------
 * @arquivo    : classes/LeadRepository.php
 * @descricao  : Persistência segura de leads em kairos_leads via PDO.
 * @versao     : 3.2
 * -----------------------------------------------------------------------------
 */

class LeadRepository
{
    private PDO $pdo;

    /** @var string[] Whitelist de status permitidos no funil */
    private const STATUS_PERMITIDOS = [
        'Novo',
        'Contatado',
        'Em Negociacao',
        'Fechado',
        'Perdido',
    ];

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Grava um novo lead em kairos_leads utilizando prepared statements.
     *
     * @param array<string, mixed> $dados
     */
    public function salvarLead(array $dados, string $funil = 'geral', int $workspaceId = 3): int
    {
        $funilLimpo = $this->sanitizarFunil($funil);
        $statusFunil = $this->validarStatus($dados['status_funil'] ?? 'Novo');

        $nome = mb_substr(trim((string) ($dados['nome'] ?? '')), 0, 120, 'UTF-8');
        $whatsapp = mb_substr(trim((string) ($dados['whatsapp'] ?? '')), 0, 30, 'UTF-8');

        $empresa = trim((string) ($dados['empresa'] ?? ''));
        $empresa = $empresa !== '' ? mb_substr($empresa, 0, 150, 'UTF-8') : null;

        $email = trim((string) ($dados['email'] ?? ''));
        $email = $email !== '' ? mb_substr($email, 0, 160, 'UTF-8') : null;

        $origemUrl = trim((string) ($dados['origem_url'] ?? ''));
        $origemUrl = $origemUrl !== '' ? mb_substr($origemUrl, 0, 255, 'UTF-8') : null;

        $detalhesJson = null;
        if (isset($dados['detalhes_json']) && is_array($dados['detalhes_json']) && !empty($dados['detalhes_json'])) {
            $encoded = json_encode($dados['detalhes_json'], JSON_UNESCAPED_UNICODE);
            $detalhesJson = ($encoded !== false) ? $encoded : null;
        } elseif (isset($dados['detalhes']) && is_array($dados['detalhes']) && !empty($dados['detalhes'])) {
            $encoded = json_encode($dados['detalhes'], JSON_UNESCAPED_UNICODE);
            $detalhesJson = ($encoded !== false) ? $encoded : null;
        }

        $sql = 'INSERT INTO kairos_leads (
                    workspace_id,
                    funil,
                    status_funil,
                    nome,
                    empresa,
                    email,
                    whatsapp,
                    origem_url,
                    detalhes_json
                ) VALUES (
                    :workspace_id,
                    :funil,
                    :status_funil,
                    :nome,
                    :empresa,
                    :email,
                    :whatsapp,
                    :origem_url,
                    :detalhes_json
                )';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':workspace_id'  => $workspaceId,
            ':funil'         => $funilLimpo,
            ':status_funil'  => $statusFunil,
            ':nome'          => $nome,
            ':empresa'       => $empresa,
            ':email'         => $email,
            ':whatsapp'      => $whatsapp,
            ':origem_url'    => $origemUrl,
            ':detalhes_json' => $detalhesJson,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Lista leads filtrados obrigatoriamente por workspace e funil (e status opcional).
     *
     * @return array<int, array<string, mixed>>
     */
    public function listarPorFunil(string $funil, ?string $status = null, int $workspaceId = 3): array
    {
        $funilLimpo = $this->sanitizarFunil($funil);

        $params = [
            ':workspace_id' => $workspaceId,
            ':funil'        => $funilLimpo,
        ];

        $sql = 'SELECT id, workspace_id, funil, status_funil, nome, empresa, email, whatsapp, origem_url, detalhes_json, criado_em, atualizado_em
                FROM kairos_leads
                WHERE workspace_id = :workspace_id
                  AND funil = :funil';

        if ($status !== null && trim($status) !== '') {
            $sql .= ' AND status_funil = :status_funil';
            $params[':status_funil'] = $this->validarStatus($status);
        }

        $sql .= ' ORDER BY criado_em DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function sanitizarFunil(string $funil): string
    {
        $limpo = strtolower(trim($funil));
        $limpo = preg_replace('/[^a-z0-9_-]/', '', $limpo) ?? '';
        $limpo = substr($limpo, 0, 60);

        return $limpo !== '' ? $limpo : 'geral';
    }

    private function validarStatus(mixed $status): string
    {
        $valor = trim((string) $status);
        if (in_array($valor, self::STATUS_PERMITIDOS, true)) {
            return $valor;
        }

        return 'Novo';
    }
}
