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

-- A despejar dados para tabela pap.anexos_projeto: ~10 rows (aproximadamente)
DELETE FROM `anexos_projeto`;
INSERT INTO `anexos_projeto` (`ID_Anexo`, `Projeto_ID`, `Título`, `Descrição`, `Link_Anexo`, `Data_Anexo`, `User_ID`) VALUES
	(3, 3, 'sss', 'sdas', 'png-transparent-bumper-sports-car-mazda-rx-8-mazda-rx8-compact-car-car-mode-of-transport.png', '2025-06-27', 1),
	(5, 3, 'teste', 'teeste', 'imgmazda.png', '2025-07-03', 7),
	(17, 3, 'sd', 'sd', 'docs/Projetos/P_3/Anexos/anexo_686fe6cd6bf27.sql', '2025-07-10', 1),
	(18, 35, 'sss', 'sss', 'docs/Projetos/P_35/Anexos/anexo_686fe9ed75c07.sql', '2025-07-10', 1),
	(19, 35, 'ww', 'ww', '../docs/Projetos/P_35/Anexos/anexo_686feae23d58d.docx', '2025-07-10', 1),
	(20, 36, 'teste', 'teste', '../docs/Projetos/P_36/Anexos/anexo_686fec7c60a2e.sql', '2025-07-10', 1),
	(21, 37, 'aaa', 'aaa', '../docs/Projetos/P_37/Anexos/anexo_68711b421611d.sql', '2025-07-11', 7),
	(23, 35, 'asdasd', 'asdasda', '../docs/Projetos/P_35/Anexos/anexo_6872559e3b728.sql', '2025-07-12', 12),
	(24, 39, 'blabla', 'blele', '../docs/Projetos/P_39/Anexos/anexo_6874c63dd2f38.sql', '2025-07-14', 1),
	(25, 40, '90', 'como fazer 90grau', '../docs/Projetos/P_40/Anexos/anexo_68750045433bd.sql', '2025-07-14', 15);

-- A despejar dados para tabela pap.anexos_tarefa: ~9 rows (aproximadamente)
DELETE FROM `anexos_tarefa`;
INSERT INTO `anexos_tarefa` (`ID_Anexo`, `ID_Tarefa`, `Título`, `Descrição`, `Link_Anexo`, `Data_Anexo`, `User_ID`) VALUES
	(2, 3, 'asas', 'asas', 'C:\\xampp\\htdocs\\HD12ºL\\PM\\img\\png-transparent-bumper-sports-car-mazda-rx-8-mazda-rx8-compact-car-car-mode-of-transport.png', '2025-06-27 16:11:59', 1),
	(3, 2, 'wwww', 'wwww', 'C:\\xampp\\htdocs\\HD12ºL\\PM\\img\\png-transparent-bumper-sports-car-mazda-rx-8-mazda-rx8-compact-car-car-mode-of-transport.png', '2025-06-27 16:35:26', 7),
	(4, 1, 'teste', 'ere', '../docs/Projetos/P_0/T_1/Anexos/anexo_687393c21397b.sql', '2025-07-13 12:08:50', 1),
	(5, 15, 'www', 'ww', '../docs/Projetos/P_0/T_15/Anexos/anexo_6873940fcf7a1.sql', '2025-07-13 12:10:07', 1),
	(6, 1, 'sdsd', 'sds', '../docs/Projetos/P_0/T_1/Anexos/anexo_6873969eba3ad.sql', '2025-07-13 12:21:02', 1),
	(7, 25, 'sds', 'sds', '../docs/Projetos/P_35/T_25/Anexos/anexo_68739a546edee.sql', '2025-07-13 12:36:52', 1),
	(8, 25, 'hhh', 'hh', '../docs/Projetos/P_35/T_25/Anexos/anexo_6873a4b961970.sql', '2025-07-13 13:21:13', 1),
	(9, 25, 'wd', 'we', '../docs/Projetos/P_35/T_25/Anexos/anexo_6873a94c2a39e.png', '2025-07-13 13:40:44', 1),
	(10, 34, 'sss', 'ssss', '../docs/Projetos/P_39/T_34/Anexos/anexo_6874c6f2dfe40.sql', '2025-07-14 09:59:30', 1);

-- A despejar dados para tabela pap.comentarios_projeto: ~55 rows (aproximadamente)
DELETE FROM `comentarios_projeto`;
INSERT INTO `comentarios_projeto` (`ID_Comentario`, `Projeto_ID`, `Comentario`, `Data_Comentario`, `User_ID`) VALUES
	(1, 3, 'zdfh tfhth dgfh dg sdfghsdfgh sdf', '2025-06-27 00:00:00', 7),
	(2, 3, 'tojg wlt', '2025-06-27 16:06:10', 1),
	(3, 3, 'Olá equipa como está o estado do projeto atualmente?', '2025-07-03 17:44:21', 1),
	(4, 3, 'dfefdf', '2025-07-08 16:32:17', 1),
	(5, 3, 'sadasd', '2025-07-08 16:33:00', 1),
	(6, 3, 'trynrt  yrt yrtyrty rty rty rty', '2025-07-08 16:34:35', 1),
	(7, 3, 'we we we', '2025-07-08 16:44:52', 1),
	(8, 3, 'wdwew', '2025-07-08 16:45:05', 1),
	(9, 3, 'bom dia', '2025-07-08 16:45:17', 1),
	(10, 3, 'qwewe', '2025-07-08 16:47:17', 1),
	(11, 3, 'qw', '2025-07-08 16:49:52', 1),
	(12, 3, 'ola maria', '2025-07-08 16:50:15', 1),
	(13, 3, 'wwww', '2025-07-08 16:53:25', 1),
	(14, 3, 'uiiouio', '2025-07-08 16:56:37', 1),
	(15, 3, 'dfg gdfgdfgfdgd', '2025-07-08 16:57:20', 1),
	(16, 35, 'sdfg sdfg fds gsdfg', '2025-07-08 17:03:58', 1),
	(17, 35, 'gfhj gjfghjfghj fg jfghj ghj fghj fgj fghj fhj fghj fgh', '2025-07-08 17:05:46', 1),
	(18, 3, 'xxxxxxxx', '2025-07-08 17:15:27', 1),
	(19, 3, 'yyyyyyyy', '2025-07-08 17:19:32', 1),
	(20, 3, 'zzzzzzzzzzz', '2025-07-08 17:26:32', 1),
	(21, 35, 'aaaaaaaaa', '2025-07-08 17:28:15', 1),
	(22, 35, 'aaaaaaaaa', '2025-07-08 17:28:15', 1),
	(23, 35, 'bbbbb', '2025-07-08 17:28:48', 1),
	(24, 35, 'bbbbb', '2025-07-08 17:28:48', 1),
	(25, 35, 'ccccccc', '2025-07-08 17:30:08', 1),
	(26, 35, 'ddddddddddd', '2025-07-08 17:32:42', 1),
	(27, 35, 'eeeeeeee', '2025-07-08 17:34:55', 1),
	(28, 35, 'ffff', '2025-07-08 17:36:58', 1),
	(29, 3, 'gfhfgh fghfghfgh', '2025-07-09 10:27:18', 1),
	(30, 35, 'asasa', '2025-07-09 10:59:54', 1),
	(31, 3, 'ola', '2025-07-09 11:18:57', 7),
	(32, 3, 'ola', '2025-07-09 11:18:57', 7),
	(33, 3, 'l', '2025-07-09 11:19:29', 7),
	(34, 3, 'l', '2025-07-09 11:19:29', 7),
	(35, 3, 'l', '2025-07-09 11:19:29', 7),
	(36, 3, 'l', '2025-07-09 11:19:29', 7),
	(37, 35, 'sss', '2025-07-09 11:23:21', 7),
	(38, 35, 'sss', '2025-07-09 11:23:21', 7),
	(39, 35, 'sss', '2025-07-09 11:23:21', 7),
	(40, 35, 'sd', '2025-07-09 11:24:54', 7),
	(41, 35, 'arroz', '2025-07-09 11:47:52', 1),
	(42, 35, 'massa', '2025-07-09 13:34:46', 1),
	(43, 35, 'sdsdsd', '2025-07-09 13:35:12', 1),
	(44, 35, 'www', '2025-07-09 13:38:30', 1),
	(45, 35, 'jj', '2025-07-09 13:39:05', 1),
	(46, 35, 'asa', '2025-07-09 13:58:09', 1),
	(47, 35, 'ddfd', '2025-07-10 16:55:43', 1),
	(48, 35, 'wwew', '2025-07-10 17:05:39', 1),
	(49, 35, 'assds', '2025-07-10 17:13:35', 1),
	(50, 37, 'ola equipa', '2025-07-11 15:10:43', 7),
	(51, 35, 'ola', '2025-07-11 15:29:57', 1),
	(52, 35, 'saadsda', '2025-07-12 13:31:10', 12),
	(53, 39, 'ola', '2025-07-14 09:57:03', 1),
	(54, 40, 'Olá equipa', '2025-07-14 14:04:26', 15),
	(55, 40, 'adeus', '2025-07-14 14:04:41', 15);

-- A despejar dados para tabela pap.comentarios_tarefa: ~7 rows (aproximadamente)
DELETE FROM `comentarios_tarefa`;
INSERT INTO `comentarios_tarefa` (`ID_Comentario`, `ID_Tarefa`, `Comentario`, `Data_Comentario`, `User_ID`) VALUES
	(2, 1, 'SSSSSs', '2025-06-26 00:00:00', 1),
	(3, 1, 'abcdefgthijko', '2025-06-27 00:00:00', 7),
	(4, 2, 'wefdefdsdafdsdsdfsd sdfsd fsdfs fsdf sd', '2025-06-27 16:35:54', 2),
	(5, 25, 'ola', '2025-07-13 13:49:08', 1),
	(6, 34, 'ola', '2025-07-14 10:00:01', 1),
	(7, 37, 'sedsd', '2025-07-14 14:07:11', 15),
	(8, 37, 'wew', '2025-07-14 14:07:29', 15);

-- A despejar dados para tabela pap.equipa_projeto: ~23 rows (aproximadamente)
DELETE FROM `equipa_projeto`;
INSERT INTO `equipa_projeto` (`Projeto_ID`, `User_ID`) VALUES
	(1, 1),
	(1, 2),
	(3, 2),
	(3, 3),
	(3, 7),
	(16, 2),
	(20, 1),
	(34, 1),
	(35, 1),
	(35, 7),
	(35, 12),
	(36, 1),
	(36, 7),
	(36, 8),
	(37, 1),
	(37, 2),
	(37, 7),
	(38, 12),
	(39, 1),
	(39, 7),
	(39, 8),
	(40, 7),
	(40, 15);

-- A despejar dados para tabela pap.equipa_tarefa: ~30 rows (aproximadamente)
DELETE FROM `equipa_tarefa`;
INSERT INTO `equipa_tarefa` (`ID_Tarefa`, `User_ID`) VALUES
	(1, 7),
	(2, 1),
	(2, 2),
	(3, 1),
	(6, 1),
	(7, 3),
	(8, 1),
	(13, 3),
	(14, 2),
	(15, 1),
	(15, 7),
	(23, 1),
	(24, 1),
	(25, 1),
	(26, 1),
	(27, 1),
	(28, 1),
	(28, 2),
	(29, 7),
	(30, 7),
	(31, 7),
	(32, 7),
	(33, 12),
	(34, 1),
	(34, 7),
	(35, 1),
	(36, 1),
	(37, 1),
	(37, 7),
	(37, 15);

-- A despejar dados para tabela pap.estado: ~4 rows (aproximadamente)
DELETE FROM `estado`;
INSERT INTO `estado` (`ID_Estado`, `Nome_Estado`) VALUES
	(1, 'Em Andamento'),
	(2, 'Concluído'),
	(3, 'Eliminado'),
	(4, 'Novo');

-- A despejar dados para tabela pap.estado_projeto: ~10 rows (aproximadamente)
DELETE FROM `estado_projeto`;
INSERT INTO `estado_projeto` (`Projeto_ID`, `ID_Estado`, `Data_Estado`, `User_ID`) VALUES
	(3, 1, '2025-07-08', 1),
	(20, 3, '2025-07-14', 1),
	(26, 3, '2025-07-13', 1),
	(34, 3, '2025-07-14', 1),
	(35, 4, '2025-07-14', 1),
	(36, 3, '2025-07-09', 1),
	(37, 1, '2025-07-11', 7),
	(38, 4, '2025-07-12', 12),
	(39, 1, '2025-07-14', 1),
	(40, 3, '2025-07-14', 15);

-- A despejar dados para tabela pap.estado_tarefa: ~26 rows (aproximadamente)
DELETE FROM `estado_tarefa`;
INSERT INTO `estado_tarefa` (`ID_Tarefa`, `ID_Estado`, `Data_Estado`, `User_ID`) VALUES
	(1, 1, '2025-06-30', 7),
	(1, 2, '2025-07-14', 1),
	(2, 1, '2025-05-28', 3),
	(3, 3, '2025-07-14', 1),
	(6, 3, '2025-07-13', 1),
	(7, 4, '2025-06-28', 7),
	(8, 3, '2025-07-13', 1),
	(13, 1, '2025-07-07', 1),
	(14, 4, '2025-07-07', 1),
	(15, 4, '2025-07-10', 1),
	(23, 4, '2025-07-08', 1),
	(24, 3, '2025-07-08', 1),
	(25, 4, '2025-07-08', 1),
	(26, 1, '2025-07-08', 1),
	(26, 3, '2025-07-14', 1),
	(27, 3, '2025-07-14', 1),
	(28, 4, '2025-07-09', 2),
	(29, 4, '2025-07-09', 1),
	(30, 4, '2025-07-11', 7),
	(31, 4, '2025-07-11', 7),
	(32, 4, '2025-07-11', 7),
	(33, 4, '2025-07-12', 12),
	(34, 4, '2025-07-14', 1),
	(35, 4, '2025-07-14', 1),
	(36, 4, '2025-07-14', 1),
	(37, 3, '2025-07-14', 15);

-- A despejar dados para tabela pap.prioridade: ~3 rows (aproximadamente)
DELETE FROM `prioridade`;
INSERT INTO `prioridade` (`ID_Prioridade`, `Nome_Prioridade`, `Cor_Prioridade`) VALUES
	(1, 'Alta', '#e60000'),
	(2, 'Média', '#fbff00'),
	(3, 'Baixa', '#00ff04');

-- A despejar dados para tabela pap.prioridade_projeto: ~12 rows (aproximadamente)
DELETE FROM `prioridade_projeto`;
INSERT INTO `prioridade_projeto` (`Projeto_ID`, `ID_Prioridade`, `Data_Prioridade`, `User_ID`) VALUES
	(3, 1, '2025-07-08', 1),
	(4, 3, '2025-05-28', 2),
	(16, 1, '2025-06-23', 2),
	(20, 2, '2025-07-08', 1),
	(26, 2, '2025-07-07', 1),
	(34, 3, '2025-07-08', 1),
	(35, 1, '2025-07-14', 1),
	(36, 3, '2025-07-09', 1),
	(37, 3, '2025-07-11', 7),
	(38, 1, '2025-07-12', 12),
	(39, 2, '2025-07-14', 1),
	(40, 3, '2025-07-14', 15);

-- A despejar dados para tabela pap.projeto: ~14 rows (aproximadamente)
DELETE FROM `projeto`;
INSERT INTO `projeto` (`Projeto_ID`, `Projeto_Name`, `Descrição`, `User_Responsável`, `Data_Início`, `Data_Fim`) VALUES
	(1, 'Sistema de Gestão', 'Desenvolvimento de um sistema de gestão.', 1, '2024-01-01', '2024-12-31'),
	(2, 'Aplicação ', 'Criação de uma aplicação para Android e iOS.', 2, '2024-02-01', '2024-11-30'),
	(3, 'MKO', 'FORD', 1, '2024-01-01', '2024-12-31'),
	(4, 'ProjetoMD3', 'Reports dos MD3', 3, '2024-02-01', '2024-11-30'),
	(16, 'www', 'wwww', 2, '2025-06-26', '2025-06-27'),
	(20, 'projeto teste', 'teste', 1, '2025-06-26', '2025-07-08'),
	(26, 'teste', 'sdddd', 1, '2025-06-25', '2025-06-26'),
	(34, 'wewe', 'wewe', 1, '2025-07-08', '2025-07-09'),
	(35, 'LEDS', 'novo modelo de LEDS', 1, '2025-07-08', '2025-07-17'),
	(36, 'll', 'ss', 1, '2025-07-09', '2025-07-10'),
	(37, 'teste', 'teste', 7, '2025-07-12', '2025-07-14'),
	(38, 'Peugeot', 'carro top', 12, '2025-07-12', '2025-07-22'),
	(39, 'BackUp', 'lelelele', 1, '2025-07-14', '2025-07-30'),
	(40, 'fortnite', 'Criar Fortnite3.0', 15, '2025-07-14', '2025-08-07');

-- A despejar dados para tabela pap.tarefa: ~24 rows (aproximadamente)
DELETE FROM `tarefa`;
INSERT INTO `tarefa` (`ID_Tarefa`, `Projeto_ID`, `Tarefa_Name`, `Descrição`, `User_Responsável`, `Data_Início`, `Data_Fim`) VALUES
	(1, 1, 'Criar Base de dados', 'Definir estrutura da base de dados.', 1, '2024-01-10', '2024-02-10'),
	(2, 3, 'Reports', 'Reparar os reports do MD3', 2, '2025-05-28', '2026-05-28'),
	(3, 1, 'testge', 'kkkkk', 1, '2025-06-27', '2025-06-28'),
	(6, 1, 'asasa', 'asasaas', 1, '2025-06-28', '2025-06-30'),
	(7, 1, 'testge', 'llllll', 3, '2025-07-03', '2025-07-03'),
	(8, 3, '32w', 'w', 1, '2024-01-01', '2024-12-31'),
	(13, 3, 'ssaa', 'aas', 3, '2024-01-01', '2024-12-31'),
	(14, 3, 'bhh', 'ugg', 2, '2024-01-01', '2024-12-31'),
	(15, 35, 'Desanho novo', 'tratar do desenho novo das lâmpadas', 1, '2025-07-08', '2025-07-17'),
	(23, 35, 'força da LED', 'ver qual é a melhor opção para a potencia da LED', 1, '2025-07-08', '2025-07-17'),
	(24, 35, 'força da LED', 'ver qual é a melhor opção para a potencia da LED', 1, '2025-07-08', '2025-07-17'),
	(25, 35, 'tarefateste', 'tarefa para uso de testes', 1, '2025-07-08', '2025-07-17'),
	(26, 35, 'sds', 'ds', 1, '2025-07-08', '2025-07-17'),
	(27, 2, 'aaaa', 'aaaaa', 1, '2024-02-01', '2024-11-30'),
	(28, 2, 'bbbbbbb', 'bbbbb', 1, '2024-02-01', '2024-11-30'),
	(29, 35, 'sss', 'wewe', 7, '2025-07-08', '2025-07-17'),
	(30, 37, 'testetask', 'sdd', 7, '2025-07-12', '2025-07-14'),
	(31, 37, 'bbb', 'bbb', 7, '2025-07-12', '2025-07-14'),
	(32, 37, 'ff', 'ff', 7, '2025-07-12', '2025-07-14'),
	(33, 38, 'Escape', 'asdasd', 12, '2025-07-12', '2025-07-22'),
	(34, 39, 'blabla', 'blublu', 1, '2025-07-14', '2025-07-16'),
	(35, 39, 'asda', 'asda', 1, '2025-07-14', '2025-07-16'),
	(36, 39, 'hhh', 'hhh', 1, '2025-07-14', '2025-07-16'),
	(37, 40, 'personagens', 'Escolha dos personagens', 15, '2025-07-14', '2025-08-07');

-- A despejar dados para tabela pap.tipouser: ~5 rows (aproximadamente)
DELETE FROM `tipouser`;
INSERT INTO `tipouser` (`Tipo_ID`, `Tipo_User`) VALUES
	(1, 'Ativo'),
	(2, 'Desativado'),
	(3, 'Novo'),
	(4, 'Admin'),
	(5, 'estagiario');

-- A despejar dados para tabela pap.utilizadores: ~10 rows (aproximadamente)
DELETE FROM `utilizadores`;
INSERT INTO `utilizadores` (`User_ID`, `User_Name`, `Senha`, `Email`, `Tipo_User`) VALUES
	(1, 'João Silva', '3decd49a6c6dce88c16a85b9a8e42b51aa36f1e2', 'joao@email.com', 1),
	(2, 'Maria Silva', 'e5057efd6afcbd2461cead01b3e29bd9922b6d42', 'maria.Silva@email.com', 1),
	(3, 'Carlos Pereira', '3208a241b0b132b2e96aafc785f3113c76f5f204', 'carlos@email.com', 1),
	(7, 'Hugo Dias', '8ccb91230ce73c0f3086ee7c4433bf09bc798b93', 'hugo.fontouradias@gmail.com', 1),
	(8, 'Pedro Ribeiro', 'b3b741430f87b0360174c550a4066810cd5b510f', 'pedro@email.com', 1),
	(9, 'utilizador de teste', 'bc0f04686952e9c7f6b59893847150c134c541a0', 'dd@email.com', 2),
	(11, 'Admin', '32a44abb7a66e19ef716f60478e030165c233aea', 'Admin@gmail.com', 4),
	(12, 'Assunção Fontoura Dias', '1ffcd91318a3dee16cac12971cb17862aba754ea', 'mariafontoura74@gmail.com', 1),
	(14, 'sss', 'sss', 'ss@gmai.com', 1),
	(15, 'Rafael mota', 'ab9e63a193c323d21b6ab6c8a927b3f3d0de629c', 'mota.rafael5437@gmail.com', 1);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
