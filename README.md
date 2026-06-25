# clinical_project
Projeto final de uma clinica com landing page e crud para os alunos do curso de Desenvolvimento Web


clinica/
│
├── config/
│   └── conexao.php - feito
│
├── helpers/
│   └── verificar_sessao.php
│
├── actions/  <-- (Apenas arquivos de lógica / back-end)
│   ├── processar_login.php
│   ├── processar_cadastro_usuario.php
│   ├── logout.php
│   ├── salvar_agendamento.php
│   ├── salvar_consulta_manual.php
│   ├── atualizar_consulta.php
│   └── excluir_consulta.php
│
├── assets/   <-- (CSS, Imagens, JavaScript do Front-end)
│   ├── css/
│   └── js/
│
├── admin/    <-- (Telas restritas do Administrador)
│   ├── dashboard.php
│   ├── listar_consultas.php
│   ├── editar_consulta.php
│   └── cadastrar_consulta.php
│
├── index.php  <-- (Landing Page pública) - feito
├── sucesso.php 
├── login.php
└── cadastro.php