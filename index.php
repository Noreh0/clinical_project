<?php
include("conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Clínica escola com landing page para agendamento de consultas e apresentação de especialidades.">
    <title>Clínica Vitae | Agende sua consulta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="container nav">
            <a class="brand" href="#inicio" aria-label="Clínica Vitae">
                <span class="brand-mark">+</span>
                <span>
                    <strong>Clínica Vitae</strong>
                    <small>Cuidados integrados para toda a família</small>
                </span>
            </a>

            <nav class="menu" aria-label="Navegação principal">
                <a href="#especialidades">Especialidades</a>
                <a href="#agendamento">Agendar consulta</a>
                <a href="#depoimentos">Depoimentos</a>
                <a href="#contato">Contato</a>
            </nav>
        </div>
    </header>

    <main id="inicio">
        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <span class="eyebrow">Atendimento humanizado e simples</span>
                    <h1>Uma clínica pensada para acolher pacientes e organizar agendamentos com clareza.</h1>
                    <p>
                        A Clínica Vitae foi desenhada como projeto didático: uma landing page para captar leads,
                        apresentar especialidades e preparar o caminho para um painel administrativo com consultas.
                    </p>

                    <div class="hero-actions">
                        <a class="button button-primary" href="#agendamento">Solicitar agendamento</a>
                        <a class="button button-secondary" href="#especialidades">Ver especialidades</a>
                    </div>

                    <ul class="hero-metrics" aria-label="Destaques da clínica">
                        <li><strong>4</strong><span>especialidades em destaque</span></li>
                        <li><strong>100%</strong><span>foco em experiência do paciente</span></li>
                        <li><strong>1</strong><span>fluxo simples para a turma evoluir</span></li>
                    </ul>
                </div>

                <div class="hero-card">
                    <div class="card-badge">Agendamento rápido</div>
                    <h2>Receba um retorno da equipe</h2>
                    <p>O primeiro contato já nasce pronto para o próximo passo da aplicação.</p>

                    <div class="info-list">
                        <div>
                            <span>Horário de atendimento</span>
                            <strong>Segunda a sexta, 8h às 18h</strong>
                        </div>
                        <div>
                            <span>Canais</span>
                            <strong>Telefone, WhatsApp e formulário</strong>
                        </div>
                        <div>
                            <span>Área restrita</span>
                            <strong>Painel para secretária e médicos</strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="especialidades">
            <div class="container">
                <div class="section-heading">
                    <span class="eyebrow">Especialidades</span>
                    <h2>Uma estrutura simples para mostrar serviços e orientar o fluxo do aluno.</h2>
                </div>

                <div class="cards-grid">
                    <article class="feature-card">
                        <h3>Clínica Geral</h3>
                        <p>A porta de entrada para triagem, orientações iniciais e agendamento básico.</p>
                    </article>
                    <article class="feature-card">
                        <h3>Pediatria</h3>
                        <p>Espaço para ensinar relacionamento com responsável, cadastro e observações.</p>
                    </article>
                    <article class="feature-card">
                        <h3>Cardiologia</h3>
                        <p>Ideal para demonstrar filtros, status e acompanhamento de agenda.</p>
                    </article>
                    <article class="feature-card">
                        <h3>Ginecologia</h3>
                        <p>Especialidade que reforça cuidado, privacidade e registro de consultas.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-alt" id="agendamento">
            <div class="container appointment-grid">
                <div class="appointment-copy">
                    <span class="eyebrow">Agende sua consulta</span>
                    <h2>Formulário para captura de leads e pré-agendamento.</h2>
                    <p>
                        Neste estágio a tela já fica pronta para a integração futura com o backend.
                        O status inicial do registro poderá nascer como pendente quando a próxima etapa for implementada.
                    </p>

                    <div class="checklist">
                        <span>Nome completo</span>
                        <span>E-mail</span>
                        <span>Telefone/WhatsApp</span>
                        <span>Especialidade desejada</span>
                        <span>Mensagem ou observação</span>
                    </div>
                </div>

                <form class="appointment-form" action="cadastrar_consulta.php" method="post">
                    <label>
                        Nome completo
                        <input type="text" name="nome_paciente" placeholder="Digite o nome completo" required>
                    </label>

                    <label>
                        E-mail
                        <input type="email" name="email_paciente" placeholder="voce@exemplo.com" required>
                    </label>

                    <label>
                        Telefone / WhatsApp
                        <input type="tel" name="celular_paciente" placeholder="(00) 00000-0000" required>
                    </label>

                    <label>
                        <?php 
                        $sql = "SELECT id_atendimento, especialidade_atendimento FROM atendimento ORDER BY especialidade_atendimento";
                        $resultado = mysqli_query($conexao, $sql);
                        ?>
                        Especialidade desejada
                        <select name="id_atendimento" required>
                            <option value="">Selecione uma especialidade</option>
                            <?php 
                                while ($row = mysqli_fetch_assoc($resultado)) { 
                            ?>
                                <option value="<?=$row['id_atendimento']?>">
                                    <?= htmlspecialchars($row['especialidade_atendimento']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </label>

                    <label>
                        Mensagem / observação
                        <textarea name="observacao_paciente" rows="4" placeholder="Ex.: preferência por horário da tarde"></textarea>
                    </label>

                    <button type="submit" class="button button-primary button-full">Solicitar agendamento</button>

                    <p class="form-note">
                        A confirmação do horário ficará para a área administrativa, em uma próxima etapa do sistema.
                    </p>
                </form>
            </div>
        </section>

        <section class="section" id="depoimentos">
            <div class="container">
                <div class="section-heading">
                    <span class="eyebrow">Depoimentos</span>
                    <h2>Elementos de confiança para dar cara de produto real ao trabalho final.</h2>
                </div>

                <div class="testimonials-grid">
                    <article class="testimonial-card">
                        <p>"A navegação é simples e o pedido de consulta ficou muito claro para o paciente."</p>
                        <strong>Maria S.</strong>
                    </article>
                    <article class="testimonial-card">
                        <p>"Ótimo projeto para ensinar CRUD, autenticação e controle de status sem complicar demais."</p>
                        <strong>João P.</strong>
                    </article>
                    <article class="testimonial-card">
                        <p>"A separação entre landing page e painel administrativo ajuda muito na organização da aula."</p>
                        <strong>Fernanda L.</strong>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer" id="contato">
        <div class="container footer-grid">
            <div>
                <strong>Clínica Vitae</strong>
                <p>Projeto base para evoluir com landing page, painel administrativo e CRUD de consultas.</p>
            </div>
            <div>
                <strong>Contato</strong>
                <p>(11) 4002-8922<br>contato@clinicavitae.com.br</p>
            </div>
            <div>
                <strong>Endereço</strong>
                <p>Rua Exemplo, 123<br>Centro, São Paulo - SP</p>
            </div>
        </div>
    </footer>
</body>
</html>