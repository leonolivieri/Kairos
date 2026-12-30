-- KAIRÓS VENTURES v3.2: Tabela universal multi-tenant de captura de leads
-- Destino inicial: Localhost (XAMPP / banco kairos)
-- Compatibilidade: workspace_id INT (signed 32-bit) igual a workspaces.id (sem FK rígida nesta etapa)

CREATE TABLE IF NOT EXISTS `kairos_leads` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `workspace_id` INT NOT NULL DEFAULT 3,
  `funil` VARCHAR(60) NOT NULL DEFAULT 'geral',
  `status_funil` VARCHAR(50) NOT NULL DEFAULT 'Novo',
  `nome` VARCHAR(120) NOT NULL,
  `empresa` VARCHAR(150) NULL,
  `email` VARCHAR(160) NULL,
  `whatsapp` VARCHAR(30) NOT NULL,
  `origem_url` VARCHAR(255) NULL,
  `detalhes_json` JSON NULL,
  `criado_em` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ws_funil_status` (`workspace_id`, `funil`, `status_funil`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
