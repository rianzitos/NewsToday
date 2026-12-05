-- ============================================================
-- NewsToday — banco de dados MySQL/MariaDB
--
-- OPCIONAL: o site cria o banco e as tabelas sozinho na primeira
-- vez que é aberto. Use este arquivo só se preferir importar pelo
-- phpMyAdmin (aba Importar).
--
-- Login do painel: usuário admin | senha admin123 (troque depois!)
-- ============================================================

/*M!999999\- enable the sandbox mode */ 

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE IF NOT EXISTS `newstoday` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `newstoday`;
DROP TABLE IF EXISTS `inscritos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `inscritos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(190) NOT NULL,
  `criado_em` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `inscritos` WRITE;
/*!40000 ALTER TABLE `inscritos` DISABLE KEYS */;
/*!40000 ALTER TABLE `inscritos` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `noticias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `noticias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `subtitulo` text NOT NULL,
  `conteudo` mediumtext NOT NULL,
  `categoria` varchar(30) NOT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `autor` varchar(100) NOT NULL,
  `destaque` tinyint(1) NOT NULL DEFAULT 0,
  `visualizacoes` int(11) NOT NULL DEFAULT 0,
  `publicado_em` datetime NOT NULL,
  `atualizado_em` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_noticias_categoria` (`categoria`),
  KEY `idx_noticias_publicado` (`publicado_em`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `noticias` WRITE;
/*!40000 ALTER TABLE `noticias` DISABLE KEYS */;
INSERT INTO `noticias` VALUES (1,'Corinthians vence Vasco da Gama e conquista o tetra da Copa do Brasil','corinthians-vence-vasco-da-gama-e-conquista-o-tetra-da-copa-do-brasil','O Sport Club Corinthians Paulista é campeão da Copa do Brasil 2025! Em uma final emocionante contra o Club de Regatas Vasco da Gama, o Timão venceu com gols de Yuri Alberto e Memphis Depay, conquistando seu quarto título da competição e fazendo a festa da Fiel Torcida.','Após 8 anos de jejum de um título nacional, o Corinthians comandado por Dorival Jr é campeão da Copa do Brasil de 2025, com gols de Yuri Alberto e Memphis Depay, junto de uma jogadaça de Breno Bidon.\n\nO Sport Club Corinthians Paulista escreveu mais um capítulo histórico em sua trajetória ao conquistar a Copa do Brasil 2025. Em uma final emocionante e marcada por muita intensidade, o Timão mostrou sua força dentro de campo e contou com o talento de seus principais jogadores para garantir mais um título nacional diante de sua torcida.\n\nOs gols da conquista foram marcados por Yuri Alberto e Memphis Depay, dupla que foi decisiva ao longo da campanha e brilhou no momento mais importante da temporada. Com raça, organização e eficiência, o Corinthians confirmou sua grande fase e celebrou uma conquista que ficará marcada na memória da Fiel Torcida.','esportes','img/113366173-corinthians-dutch-forward-10-memphis-depay-celebrates-with-corinthians-forward-09-yuri.avif','Rian Rafael',1,412,'2026-12-05 17:47:59',NULL);
INSERT INTO `noticias` VALUES (2,'Vendas no varejo têm queda de 1,5% em abril e indicam perda de fôlego no consumo','vendas-no-varejo-tem-queda-de-1-5-em-abril-e-indicam-perda-de-folego-no-consumo','Resultado interrompe a sequência de altas do setor e acende o alerta entre economistas sobre o ritmo do consumo das famílias.','As vendas no varejo recuaram 1,5% em abril na comparação com o mês anterior, interrompendo a sequência de resultados positivos observada no início do ano.\n\nSegundo analistas, o desempenho reflete o orçamento mais apertado das famílias e o crédito mais caro, fatores que reduzem o espaço para compras de bens de maior valor.\n\nOs segmentos de móveis, eletrodomésticos e vestuário foram os que mais pesaram no resultado, enquanto supermercados mantiveram relativa estabilidade.','economia','img/varejo.webp','Redação NewsToday',0,198,'2026-12-05 19:07:59',NULL);
INSERT INTO `noticias` VALUES (3,'\"Não sabemos como será o futuro\", diz especialista sobre avanço de IA','nao-sabemos-como-sera-o-futuro-diz-especialista-sobre-avanco-de-ia','Pesquisadora afirma que a velocidade das mudanças exige debate público sobre regulação, educação e mercado de trabalho.','O avanço acelerado das ferramentas de inteligência artificial tem levantado dúvidas sobre o impacto da tecnologia no dia a dia das pessoas e das empresas.\n\nPara especialistas ouvidos pela reportagem, ainda é cedo para prever todos os efeitos, mas é consenso que profissionais precisarão se adaptar e aprender a trabalhar em conjunto com essas ferramentas.\n\n\"Não sabemos como será o futuro, mas sabemos que ele depende das escolhas que fazemos agora\", resume uma das entrevistadas.','tecnologia','img/cientista-da-computacao-a-atualizar-sistemas-de-ia_482257-91183.avif','Redação NewsToday',0,230,'2026-12-05 18:42:59',NULL);
INSERT INTO `noticias` VALUES (4,'Brasil empata com Marrocos em estreia da Copa do Mundo','brasil-empata-com-marrocos-em-estreia-da-copa-do-mundo','Seleção criou chances, mas esbarrou na boa marcação marroquina e saiu de campo com um ponto na primeira rodada.','A Seleção Brasileira estreou na Copa do Mundo com um empate diante do Marrocos, em partida equilibrada e de muita disputa no meio-campo.\n\nO Brasil teve mais posse de bola, mas encontrou dificuldades para furar o sistema defensivo adversário. Os marroquinos apostaram nos contra-ataques e assustaram em algumas oportunidades.\n\nCom o resultado, a equipe volta a campo na próxima rodada precisando da vitória para encaminhar a classificação.','esportes','img/SjpS5rEU-brasil-marrocos-1181x768.webp','Redação NewsToday',0,305,'2026-12-05 18:12:59',NULL);
INSERT INTO `noticias` VALUES (5,'Ancelotti diz que espera volta de Neymar para Brasil x Escócia, declaração anima torcedores','ancelotti-diz-que-espera-volta-de-neymar-para-brasil-x-escocia-declaracao-anima-torcedores','Técnico da Seleção afirmou que o camisa 10 evolui bem na recuperação e pode ser opção para o próximo jogo.','Em entrevista coletiva, Carlo Ancelotti afirmou que espera contar com Neymar para a partida contra a Escócia.\n\nSegundo o treinador, o atacante tem respondido bem aos treinamentos e a comissão técnica avalia diariamente a evolução física do jogador.\n\nA declaração animou os torcedores, que esperam ver o camisa 10 em campo na sequência da competição.','esportes','img/19junho26-treino-14.avif','Redação NewsToday',0,280,'2026-12-05 17:42:59',NULL);
INSERT INTO `noticias` VALUES (6,'Datafolha: Lula tem 41% e Flávio Bolsonaro, 31%, das intenções de voto no 1º turno','datafolha-lula-tem-41-e-flavio-bolsonaro-31-das-intencoes-de-voto-no-1-turno','Levantamento divulgado nesta semana mostra o cenário da disputa presidencial no primeiro turno.','Segundo o levantamento, Lula aparece com 41% das intenções de voto e Flávio Bolsonaro com 31% no cenário de primeiro turno.\n\nOs demais nomes aparecem com percentuais menores. O resultado deve orientar as estratégias das campanhas nos próximos meses.','politica','img/copia-de-foto.avif','Redação NewsToday',0,260,'2026-12-05 17:17:59',NULL);
INSERT INTO `noticias` VALUES (7,'ETs? Mistério? Susto com alerta extremo da Defesa Civil Nacional vira meme nas redes sociais','ets-misterio-susto-com-alerta-extremo-da-defesa-civil-nacional-vira-meme-nas-redes-sociais','Mensagem de teste enviada aos celulares pegou usuários de surpresa e rapidamente virou piada na internet.','Um alerta extremo disparado pela Defesa Civil Nacional assustou usuários de celular em diferentes regiões do país.\n\nA mensagem, que fazia parte de um teste do sistema, foi recebida com estranhamento e logo virou tema de memes nas redes sociais, com teorias que iam de extraterrestres a mistérios sem explicação.\n\nO órgão esclareceu que o sistema serve para avisar a população sobre situações de risco e que os testes são necessários para garantir seu funcionamento.','mundo','img/misantropia.avif','Redação NewsToday',0,220,'2026-12-05 15:47:59',NULL);
INSERT INTO `noticias` VALUES (8,'Os jovens Rian Rafael e Iago Campos são campeões da SuperCopa do Brasil Sub-20 pelo Corinthians','os-jovens-rian-rafael-e-iago-campos-sao-campeoes-da-supercopa-do-brasil-sub-20-pelo-corinthians','Dupla foi destaque da campanha e ajudou o Timão a levantar mais uma taça nas categorias de base.','Rian Rafael e Iago Campos foram campeões da SuperCopa do Brasil Sub-20 com a camisa do Corinthians.\n\nOs dois jovens tiveram atuações decisivas ao longo da competição e foram muito elogiados pela comissão técnica.\n\nO título reforça a força das categorias de base do clube, conhecidas por revelar talentos para o time profissional.','esportes','img/aniversario_corinthians_v2.png','Redação NewsToday',0,190,'2026-12-05 11:47:59',NULL);
INSERT INTO `noticias` VALUES (9,'Carregamento por indução pode se tornar padrão em smartphones','carregamento-por-inducao-pode-se-tornar-padrao-em-smartphones','Fabricantes apostam na praticidade do carregamento sem fio e novos padrões prometem mais velocidade.','O carregamento por indução, que dispensa cabos, está cada vez mais presente nos smartphones lançados no mercado.\n\nCom novos padrões que aumentam a velocidade e a eficiência, a tendência é que a tecnologia deixe de ser exclusiva de aparelhos topo de linha.\n\nEspecialistas lembram, porém, que o carregamento com fio ainda é mais rápido na maioria dos casos.','tecnologia','img/Celular-com-carregamento-por-inducao.webp','Redação NewsToday',0,140,'2026-12-05 10:47:59',NULL);
INSERT INTO `noticias` VALUES (10,'Cardiologista revela que hábito comum pode ser a causa de insônia','cardiologista-revela-que-habito-comum-pode-ser-a-causa-de-insonia','Uso de telas antes de dormir e consumo de cafeína à noite estão entre os vilões apontados pelo especialista.','Dificuldade para dormir pode estar ligada a hábitos simples do dia a dia, segundo cardiologista entrevistado pela reportagem.\n\nO uso de celulares e computadores na cama e o consumo de bebidas com cafeína no fim do dia atrapalham a produção de melatonina, hormônio que regula o sono.\n\nA recomendação é criar uma rotina: horários regulares, ambiente escuro e longe de telas pelo menos uma hora antes de deitar.','saude','img/insonia.webp','Redação NewsToday',0,175,'2026-12-05 09:47:59',NULL);
INSERT INTO `noticias` VALUES (11,'Lionel Messi marca duas vezes contra a Áustria e se torna o maior artilheiro de todos os tempos da Copa','lionel-messi-marca-duas-vezes-contra-a-austria-e-se-torna-o-maior-artilheiro-de-todos-os-tempos-da-copa','Craque argentino decide mais uma vez e entra para a história do torneio.','Lionel Messi marcou os dois gols da Argentina contra a Áustria e alcançou a marca de maior artilheiro da história das Copas do Mundo.\n\nO camisa 10 foi ovacionado pela torcida e recebeu homenagens dos companheiros ao fim da partida.\n\nCom a vitória, a Argentina segue firme na briga pela classificação.','esportes','img/messi_comemora_gol-scaled-aspect-ratio-512-320-3.webp','Redação NewsToday',0,330,'2026-12-05 07:47:59',NULL);
INSERT INTO `noticias` VALUES (12,'Jogadores do Corinthians erguem a taça da Supercopa do Brasil','jogadores-do-corinthians-erguem-a-taca-da-supercopa-do-brasil','Elenco comemorou o título com a torcida e reforçou a boa fase vivida pelo clube na temporada.','Os jogadores do Corinthians levantaram a taça da Supercopa do Brasil em uma noite de festa para a Fiel Torcida.\n\nA conquista coroa o bom trabalho do elenco e da comissão técnica ao longo da temporada.\n\nApós a cerimônia de premiação, os atletas deram a volta olímpica e comemoraram com os torcedores presentes no estádio.','esportes','img/jogadores-do-corinthians-erguem-taca-da-supercopa-do-brasil-1769984928066_v2_1920x1280.jpg','Redação NewsToday',0,210,'2026-12-04 23:47:59',NULL);
INSERT INTO `noticias` VALUES (13,'Palmeiras é rebaixado para a 4ª divisão do Campeonato Brasileiro','palmeiras-e-rebaixado-para-a-4-divisao-do-campeonato-brasileiro','Resultado histórico movimentou as redes sociais e foi o assunto mais comentado do dia.','Em um resultado que ninguém esperava, o Palmeiras foi rebaixado para a 4ª divisão do Campeonato Brasileiro.\n\nA notícia se espalhou rapidamente pelas redes sociais e virou o assunto mais comentado do dia entre torcedores de todos os clubes.','esportes',NULL,'Redação NewsToday',0,980,'2026-12-04 18:47:59',NULL);
INSERT INTO `noticias` VALUES (14,'Wellinton Teodoro, Leonardo Casellato e Ricardo Akira são eleitos os melhores professores de DS do Brasil','wellinton-teodoro-leonardo-casellato-e-ricardo-akira-sao-eleitos-os-melhores-professores-de-ds-do-brasil','Docentes do curso de Desenvolvimento de Sistemas foram reconhecidos pela dedicação e pelos projetos com os alunos.','Os professores Wellinton Teodoro, Leonardo Casellato e Ricardo Akira foram eleitos os melhores professores de Desenvolvimento de Sistemas do Brasil.\n\nO reconhecimento destaca o trabalho dos docentes na formação de novos profissionais de tecnologia e os projetos práticos desenvolvidos em sala de aula.','educacao',NULL,'Redação NewsToday',0,870,'2026-12-04 13:47:59',NULL);
INSERT INTO `noticias` VALUES (15,'Glitch Productions, produtora de animações indie, lança episódio final de \"The Amazing Digital Circus\"','glitch-productions-produtora-de-animacoes-indie-lanca-episodio-final-de-the-amazing-digital-circus','Último episódio da série animada foi aguardado por fãs do mundo inteiro.','A Glitch Productions lançou o episódio final de \"The Amazing Digital Circus\", série animada que conquistou milhões de fãs na internet.\n\nO episódio bateu recordes de visualização nas primeiras horas e gerou muitas discussões entre os fãs nas redes sociais.','mundo',NULL,'Redação NewsToday',0,760,'2026-12-04 08:47:59',NULL);
INSERT INTO `noticias` VALUES (16,'Iago Campos fica fora da escalação final de Ancelotti para a copa, decisão surpreende torcedores','iago-campos-fica-fora-da-escalacao-final-de-ancelotti-para-a-copa-decisao-surpreende-torcedores','Ausência do jogador na lista final foi uma das principais surpresas da convocação.','Iago Campos ficou de fora da lista final de Carlo Ancelotti para a Copa do Mundo.\n\nA decisão surpreendeu torcedores, que esperavam ver o jogador entre os convocados. O treinador explicou que a escolha foi técnica e que o atleta segue no radar da Seleção.','esportes',NULL,'Redação NewsToday',0,650,'2026-12-04 03:47:59',NULL);
/*!40000 ALTER TABLE `noticias` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `criado_em` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Administrador','admin','$2y$10$/4K6KQABIIeNL4s9PttbtuRztD/TASrmS6AsHTkNN.sFDyzPEMyy2','2026-12-05 19:47:59');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

