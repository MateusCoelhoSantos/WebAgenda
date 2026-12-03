-- WebAgenda: somente a ESTRUTURA do banco (sem dados), pronta para hospedagem compartilhada
-- (InfinityFree e similares). Não cria o banco: crie-o pelo painel e importe este arquivo nele.
-- Depois de importar, abra o sistema e use "Criar conta" para cadastrar o primeiro usuário.

-- --------------------------------------------------------
-- Servidor:                     127.0.0.1
-- Versão do servidor:           8.0.30 - MySQL Community Server - GPL
-- OS do Servidor:               Win64
-- HeidiSQL Versão:              12.1.0.6537
-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS=0;
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Copiando estrutura do banco de dados para webagenda

-- Copiando estrutura para tabela webagenda.pessoas
CREATE TABLE IF NOT EXISTS `pessoas` (
  `id_pessoa` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpfcnpj` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rgie` varchar(20) DEFAULT NULL,
  `nasc` date DEFAULT NULL,
  `f_j` smallint DEFAULT NULL COMMENT '0-Pessoa Fisica, 1-Pessoa Juridica',
  `tipopessoa` smallint DEFAULT NULL COMMENT '0-Usuario, 1-Cliente, 2-Medico',
  `email` varchar(50) DEFAULT NULL,
  `telefone` varchar(50) DEFAULT NULL,
  `genero` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'M-Masculino, F-Feminino, N-Não Identificado',
  `excluido` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id_pessoa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.contato
CREATE TABLE IF NOT EXISTS `contato` (
  `id_contato` int NOT NULL AUTO_INCREMENT,
  `id_pessoa` int DEFAULT NULL,
  `tipocontato` smallint DEFAULT NULL,
  `contato` varchar(50) DEFAULT NULL,
  `tipo` smallint DEFAULT NULL,
  PRIMARY KEY (`id_contato`),
  KEY `FK_contato_pessoas` (`id_pessoa`),
  CONSTRAINT `FK_contato_pessoas` FOREIGN KEY (`id_pessoa`) REFERENCES `pessoas` (`id_pessoa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.endereco
CREATE TABLE IF NOT EXISTS `endereco` (
  `id_endereco` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pessoa` int DEFAULT NULL,
  `rua` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero` varchar(50) DEFAULT NULL,
  `bairro` varchar(50) DEFAULT NULL,
  `cidade` varchar(50) DEFAULT NULL,
  `uf` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cep` varchar(50) DEFAULT NULL,
  `complemento` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id_endereco`),
  KEY `FK__endereco_pessoa` (`id_pessoa`),
  CONSTRAINT `FK__endereco_pessoa` FOREIGN KEY (`id_pessoa`) REFERENCES `pessoas` (`id_pessoa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.grupo
CREATE TABLE IF NOT EXISTS `grupo` (
  `id_grupo` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_grupo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.marca
CREATE TABLE IF NOT EXISTS `marca` (
  `id_marca` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_marca`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.estoque
CREATE TABLE IF NOT EXISTS `estoque` (
  `id_produto` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `id_fornec` int DEFAULT NULL,
  `quant` double DEFAULT NULL,
  `id_grupo` int DEFAULT NULL,
  `id_marca` int DEFAULT NULL,
  PRIMARY KEY (`id_produto`),
  KEY `FK_estoque_pessoas` (`id_fornec`),
  KEY `FK_estoque_grupo` (`id_grupo`),
  KEY `FK_estoque_marca` (`id_marca`),
  CONSTRAINT `FK_estoque_grupo` FOREIGN KEY (`id_grupo`) REFERENCES `grupo` (`id_grupo`),
  CONSTRAINT `FK_estoque_marca` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`id_marca`),
  CONSTRAINT `FK_estoque_pessoas` FOREIGN KEY (`id_fornec`) REFERENCES `pessoas` (`id_pessoa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.venda
CREATE TABLE IF NOT EXISTS `venda` (
  `id_venda` int NOT NULL AUTO_INCREMENT,
  `id_cliente` int DEFAULT NULL,
  `id_vendedor` int DEFAULT NULL,
  `tipovenda` smallint DEFAULT NULL,
  `total` double DEFAULT NULL,
  PRIMARY KEY (`id_venda`),
  KEY `FK_venda_pessoas` (`id_cliente`),
  KEY `FK_venda_pessoas_2` (`id_vendedor`),
  CONSTRAINT `FK_venda_pessoas` FOREIGN KEY (`id_cliente`) REFERENCES `pessoas` (`id_pessoa`),
  CONSTRAINT `FK_venda_pessoas_2` FOREIGN KEY (`id_vendedor`) REFERENCES `pessoas` (`id_pessoa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.itensvenda
CREATE TABLE IF NOT EXISTS `itensvenda` (
  `id_item` int NOT NULL AUTO_INCREMENT,
  `id_venda` int DEFAULT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `quant` double DEFAULT NULL,
  `precounid` double DEFAULT NULL,
  `precototal` double DEFAULT NULL,
  PRIMARY KEY (`id_item`),
  KEY `FK_itensvenda_venda` (`id_venda`),
  CONSTRAINT `FK_itensvenda_venda` FOREIGN KEY (`id_venda`) REFERENCES `venda` (`id_venda`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.quartos
CREATE TABLE IF NOT EXISTS `quartos` (
  `id_quarto` int NOT NULL AUTO_INCREMENT,
  `num_quarto` int DEFAULT NULL,
  `nome_quarto` varchar(100) NOT NULL,
  `descricao` varchar(250) DEFAULT NULL,
  `capacidade_adultos` int NOT NULL DEFAULT '2',
  `capacidade_criancas` int NOT NULL DEFAULT '0',
  `preco_diaria` decimal(10,2) NOT NULL DEFAULT '0.00',
  `tem_wifi` tinyint(1) NOT NULL DEFAULT '1',
  `tem_ar_condicionado` tinyint(1) NOT NULL DEFAULT '1',
  `tem_tv` tinyint(1) NOT NULL DEFAULT '1',
  `status` int DEFAULT NULL,
  `excluido` int DEFAULT NULL,
  PRIMARY KEY (`id_quarto`),
  UNIQUE KEY `num_quarto` (`num_quarto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.quarto_imagens
CREATE TABLE IF NOT EXISTS `quarto_imagens` (
  `id_imagem` int NOT NULL AUTO_INCREMENT,
  `id_quarto` int NOT NULL,
  `nome_arquivo` varchar(255) NOT NULL,
  PRIMARY KEY (`id_imagem`),
  KEY `id_quarto` (`id_quarto`),
  CONSTRAINT `quarto_imagens_ibfk_1` FOREIGN KEY (`id_quarto`) REFERENCES `quartos` (`id_quarto`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.reservas
CREATE TABLE IF NOT EXISTS `reservas` (
  `id_reserva` int NOT NULL AUTO_INCREMENT,
  `id_pessoa` int NOT NULL DEFAULT '0',
  `tiporeserva` smallint DEFAULT '0',
  `obs` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `horarioini` timestamp NULL DEFAULT NULL,
  `horariofin` timestamp NULL DEFAULT NULL,
  `quant_pessoas` double DEFAULT '0',
  `valor` double DEFAULT '0',
  `finalizado` smallint DEFAULT '0',
  `excluido` int NOT NULL DEFAULT '0',
  `data_reserva` date DEFAULT NULL,
  `id_quarto` int DEFAULT NULL,
  PRIMARY KEY (`id_reserva`),
  KEY `FK__pessoas` (`id_pessoa`),
  KEY `FK_quarto` (`id_quarto`) USING BTREE,
  CONSTRAINT `FK__pessoas` FOREIGN KEY (`id_pessoa`) REFERENCES `pessoas` (`id_pessoa`),
  CONSTRAINT `FK_quarto` FOREIGN KEY (`id_quarto`) REFERENCES `quartos` (`id_quarto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Copiando estrutura para tabela webagenda.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `senha` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefone` varchar(50) DEFAULT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `token_expira_em` datetime DEFAULT NULL,
  `excluido` int DEFAULT NULL,
  `cpf` varchar(11) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
