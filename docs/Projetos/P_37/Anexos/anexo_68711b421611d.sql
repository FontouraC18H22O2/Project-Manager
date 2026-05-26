-- --------------------------------------------------------
-- Anfitrião:                    127.0.0.1
-- Versão do servidor:           10.4.32-MariaDB - mariadb.org binary distribution
-- SO do servidor:               Win64
-- HeidiSQL Versão:              12.10.0.7000
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- A despejar dados para tabela pap.anexos_projeto: ~2 rows (aproximadamente)
DELETE FROM `anexos_projeto`;
INSERT INTO `anexos_projeto` (`ID_Anexo`, `Projeto_ID`, `Título`, `Descrição`, `Link_Anexo`, `Data_Anexo`, `User_ID`) VALUES
	(3, 3, 'sss', 'sdas', 'png-transparent-bumper-sports-car-mazda-rx-8-mazda-rx8-compact-car-car-mode-of-transport.png', '2025-06-27', 1),
	(5, 3, 'teste', 'teeste', 'imgmazda.png', '2025-07-03', 7);

-- A despejar dados para tabela pap.anexos_tarefa: ~2 rows (aproximadamente)
DELETE FROM `anexos_tarefa`;
INSERT INTO `anexos_tarefa` (`ID_Anexo`, `ID_Tarefa`, `Título`, `Descrição`, `Link_Anexo`, `Data_Anexo`, `User_ID`) VALUES
	(2, 3, 'asas', 'asas', 'C:\\xampp\\htdocs\\HD12ºL\\PM\\img\\png-transparent-bumper-sports-car-mazda-rx-8-mazda-rx8-compact-car-car-mode-of-transport.png', '2025-06-27 16:11:59', 1),
	(3, 2, 'wwww', 'wwww', 'C:\\xampp\\htdocs\\HD12ºL\\PM\\img\\png-transparent-bumper-sports-car-mazda-rx-8-mazda-rx8-compact-car-car-mode-of-transport.png', '2025-06-27 16:35:26', 7);

-- A despejar dados para tabela pap.comentarios_projeto: ~3 rows (aproximadamente)
DELETE FROM `comentarios_projeto`;
INSERT INTO `comentarios_projeto` (`ID_Comentario`, `Projeto_ID`, `Comentario`, `Data_Comentario`, `User_ID`) VALUES
	(1, 3, 'zdfh tfhth dgfh dg sdfghsdfgh sdf', '2025-06-27 00:00:00', 7),
	(2, 3, 'tojg wlt', '2025-06-27 16:06:10', 1),
	(3, 3, 'Olá equipa como está o estado do projeto atualmente?', '2025-07-03 17:44:21', 1);

-- A despejar dados para tabela pap.comentarios_tarefa: ~3 rows (aproximadamente)
DELETE FROM `comentarios_tarefa`;
INSERT INTO `comentarios_tarefa` (`ID_Comentario`, `ID_Tarefa`, `Comentario`, `Data_Comentario`, `User_ID`) VALUES
	(2, 1, 'SSSSSs', '2025-06-26 00:00:00', 1),
	(3, 1, 'abcdefgthijko', '2025-06-27 00:00:00', 7),
	(4, 2, 'wefdefdsdafdsdsdfsd sdfsd fsdfs fsdf sd', '2025-06-27 16:35:54', 2);

-- A despejar dados para tabela pap.equipa_projeto: ~7 rows (aproximadamente)
DELETE FROM `equipa_projeto`;
INSERT INTO `equipa_projeto` (`Projeto_ID`, `User_ID`) VALUES
	(1, 1),
	(1, 2),
	(3, 2),
	(3, 7),
	(3, 8),
	(16, 2),
	(20, 1);

-- A despejar dados para tabela pap.equipa_tarefa: ~7 rows (aproximadamente)
DELETE FROM `equipa_tarefa`;
INSERT INTO `equipa_tarefa` (`ID_Tarefa`, `User_ID`) VALUES
	(2, 1),
	(2, 2),
	(3, 1),
	(6, 1),
	(7, 3),
	(8, 1),
	(13, 3);

-- A despejar dados para tabela pap.estado: ~4 rows (aproximadamente)
DELETE FROM `estado`;
INSERT INTO `estado` (`ID_Estado`, `Nome_Estado`) VALUES
	(1, 'Em Andamento'),
	(2, 'Concluído'),
	(3, 'Eliminado'),
	(4, 'Novo');

-- A despejar dados para tabela pap.estado_projeto: ~1 rows (aproximadamente)
DELETE FROM `estado_projeto`;
INSERT INTO `estado_projeto` (`Projeto_ID`, `ID_Estado`, `Data_Estado`, `User_ID`) VALUES
	(3, 1, '2025-05-28', 3);

-- A despejar dados para tabela pap.estado_tarefa: ~6 rows (aproximadamente)
DELETE FROM `estado_tarefa`;
INSERT INTO `estado_tarefa` (`ID_Tarefa`, `ID_Estado`, `Data_Estado`, `User_ID`) VALUES
	(1, 1, '2025-06-30', 7),
	(2, 1, '2025-05-28', 3),
	(6, 1, '2025-06-27', 1),
	(7, 4, '2025-06-28', 7),
	(8, 1, '2025-07-07', 1),
	(13, 1, '2025-07-07', 1);

-- A despejar dados para tabela pap.prioridade: ~3 rows (aproximadamente)
DELETE FROM `prioridade`;
INSERT INTO `prioridade` (`ID_Prioridade`, `Nome_Prioridade`, `Cor_Prioridade`) VALUES
	(1, 'Alta', 'Vermelho'),
	(2, 'Média', 'Amarelo'),
	(3, 'Baixa', 'Verde');

-- A despejar dados para tabela pap.prioridade_projeto: ~4 rows (aproximadamente)
DELETE FROM `prioridade_projeto`;
INSERT INTO `prioridade_projeto` (`Projeto_ID`, `ID_Prioridade`, `Data_Prioridade`, `User_ID`) VALUES
	(4, 3, '2025-05-28', 2),
	(16, 1, '2025-06-23', 2),
	(20, 2, '2025-06-24', 1),
	(26, 2, '2025-07-07', 1);

-- A despejar dados para tabela pap.projeto: ~7 rows (aproximadamente)
DELETE FROM `projeto`;
INSERT INTO `projeto` (`Projeto_ID`, `Projeto_Name`, `Descrição`, `User_Responsável`, `Data_Início`, `Data_Fim`) VALUES
	(1, 'Sistema de Gestão', 'Desenvolvimento de um sistema de gestão.', 1, '2024-01-01', '2024-12-31'),
	(2, 'Aplicação ', 'Criação de uma aplicação para Android e iOS.', 2, '2024-02-01', '2024-11-30'),
	(3, 'MKO', 'FORD', 1, '2024-01-01', '2024-12-31'),
	(4, 'ProjetoMD3', 'Reports dos MD3', 3, '2024-02-01', '2024-11-30'),
	(16, 'www', 'wwww', 2, '2025-06-26', '2025-06-27'),
	(20, 'projeto teste', 'teste', 1, '2025-06-25', '2025-06-26'),
	(26, 'teste', 'sdddd', 1, '2025-06-25', '2025-06-26');

-- A despejar dados para tabela pap.tarefa: ~7 rows (aproximadamente)
DELETE FROM `tarefa`;
INSERT INTO `tarefa` (`ID_Tarefa`, `Projeto_ID`, `Tarefa_Name`, `Descrição`, `User_Responsável`, `Data_Início`, `Data_Fim`) VALUES
	(1, 1, 'Criar Base de dados', 'Definir estrutura da base de dados.', 1, '2024-01-10', '2024-02-10'),
	(2, 3, 'Reports', 'Reparar os reports do MD3', 2, '2025-05-28', '2026-05-28'),
	(3, 1, 'testge', 'kkkkk', 1, '2025-06-27', '2025-06-28'),
	(6, 1, 'asasa', 'asasaas', 1, '2025-06-28', '2025-06-30'),
	(7, 1, 'testge', 'llllll', 3, '2025-07-03', '2025-07-03'),
	(8, 3, '32w', 'w', 1, '2024-01-01', '2024-12-31'),
	(13, 3, 'ssaa', 'aas', 3, '2024-01-01', '2024-12-31');

-- A despejar dados para tabela pap.tipouser: ~4 rows (aproximadamente)
DELETE FROM `tipouser`;
INSERT INTO `tipouser` (`Tipo_ID`, `Tipo_User`) VALUES
	(1, 'Ativo'),
	(2, 'Desativado'),
	(3, 'Novo'),
	(4, 'Admin');

-- A despejar dados para tabela pap.utilizadores: ~7 rows (aproximadamente)
DELETE FROM `utilizadores`;
INSERT INTO `utilizadores` (`User_ID`, `User_Name`, `Senha`, `Email`, `Tipo_User`) VALUES
	(1, 'João Silva', '3decd49a6c6dce88c16a85b9a8e42b51aa36f1e2', 'joao@email.com', 1),
	(2, 'Maria Santos', '3d369c6941b9936348a0fb1fa3466428878637f9', 'maria@email.com', 1),
	(3, 'Carlos Pereira', '3208a241b0b132b2e96aafc785f3113c76f5f204', 'carlos@email.com', 1),
	(7, 'Hugo Dias', 'cedecd5169104831b817588f11dfd4a375cebd0c', 'hugo.fontouradias@gmail.com', 1),
	(8, 'Pedro Ribeiro', 'b3b741430f87b0360174c550a4066810cd5b510f', 'pedro@email.com', 1),
	(9, 'utilizador de teste', 'bc0f04686952e9c7f6b59893847150c134c541a0', 'dd@email.com', 1),
	(11, 'Admin', '32a44abb7a66e19ef716f60478e030165c233aea', 'Admin@gmail.com', NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
