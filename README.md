# Sistema de Gestão de Notas - VidaPlus

## 📋 Descrição do Projeto

Sistema de gerenciamento de notas clínicas desenvolvido como parte do Projeto Multidisciplinar para o Sistema de Gestão Hospitalar e de Serviços de Saúde (SGHSS) da instituição VidaPlus.

**Aluno:** Pedro cristovao dos santos
**Curso:** Análise e Desenvolvimento de Sistemas
**Professor:** Winston Sen Lun Fung
**Ano:** 2025

---

## 🎯 Objetivo

Implementar um CRUD (Create, Read, Update, Delete) de Notas Clínicas, permitindo registrar anotações internas relacionadas a pacientes, garantindo segurança e conformidade com a LGPD.

---

## 📁 Estrutura do Projeto

```
Notas/
├── backend/
│   ├── conexao.php              # Configuração de conexão com banco de dados
│   ├── login.php                # Página de login
│   ├── login_process.php        # Processamento de autenticação
│   ├── logout.php               # Logout do sistema
│   ├── dashboard.php            # Dashboard principal
│   └── notas/
│       ├── index.php            # Listar notas (JSON)
│       ├── criar.php            # Criar nova nota
│       ├── editar.php           # Editar nota existente
│       └── api.php              # API REST completa (GET, POST, PUT, DELETE)
├── frontend/
│   ├── login.html               # Interface de login
│   └── dashboard.html           # Interface do dashboard
├── sql/
│   └── schema.sql               # Schema do banco de dados
├── docs/
│   └── postman_collection.json  # Coleção Postman para testes
└── README.md
```

---

## ✅ Requisitos Funcionais

| ID | Descrição | Status |
|----|-----------|--------|
| RF01 | Registrar nota clínica | ✅ Implementado |
| RF02 | Listar notas clínicas | ✅ Implementado |
| RF03 | Visualizar nota específica | ✅ Implementado |
| RF04 | Editar nota clínica | ✅ Implementado |
| RF05 | Excluir nota clínica | ✅ Implementado |
| RF06 | Registrar usuário responsável pela nota | ✅ Implementado |

---

## 🔒 Requisitos Não Funcionais

| ID | Descrição | Status |
|----|-----------|--------|
| RNF01 | Armazenamento de data e hora automático | ✅ Implementado (TIMESTAMP) |
| RNF02 | Proteção de dados (LGPD) | ✅ Implementado (Autenticação + Prepared Statements) |
| RNF03 | API em JSON | ✅ Implementado |
| RNF04 | Autenticação obrigatória | ✅ Implementado (Sessions) |
| RNF05 | Resposta em até 2 segundos | ✅ Otimizado (Índices no BD) |

---

## 🗄️ Modelagem do Banco de Dados

### Tabela: `usuarios`
```sql
- id (INT, PK, AUTO_INCREMENT)
- nome (VARCHAR)
- email (VARCHAR, UNIQUE)
- senha (VARCHAR - hash)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### Tabela: `notas`
```sql
- id (INT, PK, AUTO_INCREMENT)
- usuario_id (INT, FK -> usuarios.id)
- titulo (VARCHAR)
- conteudo (TEXT)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

**Nota:** A estrutura atual usa `notas` genéricas. Para adequação completa ao projeto, seria necessário adicionar:
- Campo `paciente_id` (FK para tabela de pacientes)
- Renomear para `notas_clinicas`

---

## 🚀 Endpoints da API

### Autenticação
- **POST** `/backend/login_process.php` - Login
- **GET** `/backend/logout.php` - Logout

### Notas (API REST - JSON)
- **GET** `/backend/notas/api.php` - Listar todas as notas
- **GET** `/backend/notas/api.php?id={id}` - Obter nota específica
- **POST** `/backend/notas/api.php` - Criar nova nota
- **PUT** `/backend/notas/api.php` - Atualizar nota
- **DELETE** `/backend/notas/api.php` - Deletar nota

### Notas (Form-based)
- **GET** `/backend/notas/index.php` - Listar notas
- **POST** `/backend/notas/criar.php` - Criar nota
- **POST** `/backend/notas/editar.php` - Editar nota

---

## 🔧 Instalação e Configuração

### 1. Requisitos
- PHP 7.4+
- MySQL 5.7+
- Servidor Apache/Nginx (XAMPP, WAMP, etc.)

### 2. Configuração do Banco de Dados
```bash
# Importar o schema
mysql -u root -p < sql/schema.sql
```

### 3. Configurar Conexão
Edite `backend/conexao.php` com suas credenciais:
```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tarefa";
```

### 4. Acessar o Sistema
```
http://localhost/Notas/frontend/login.html
```

**Credenciais de teste:**
- Email: `teste@email.com`
- Senha: `123456`

---

## 🧪 Plano de Testes

| ID | Caso de Teste | Endpoint | Método | Status |
|----|---------------|----------|--------|--------|
| CT01 | Criar nota válida | `/backend/notas/api.php` | POST | ✅ |
| CT02 | Criar nota sem dados obrigatórios | `/backend/notas/api.php` | POST | ✅ |
| CT03 | Editar nota existente | `/backend/notas/api.php` | PUT | ✅ |
| CT04 | Excluir nota | `/backend/notas/api.php` | DELETE | ✅ |
| CT05 | Listar todas as notas | `/backend/notas/api.php` | GET | ✅ |
| CT06 | Obter nota específica | `/backend/notas/api.php?id=1` | GET | ✅ |
| CT07 | Acesso sem autenticação | Qualquer endpoint | ANY | ✅ |

### Testando com Postman
Importe a coleção: `docs/postman_collection.json`

---

## 🔐 Segurança Implementada

1. **Autenticação por Sessão** - Todos os endpoints verificam login
2. **Prepared Statements** - Proteção contra SQL Injection
3. **Password Hashing** - Senhas armazenadas com `password_hash()`
4. **Validação de Propriedade** - Usuário só acessa suas próprias notas
5. **LGPD Compliance** - Dados sensíveis protegidos

---

## 📊 Adequação ao Projeto Multidisciplinar

### ✅ Pontos Implementados
- ✅ CRUD completo de notas
- ✅ API REST em JSON
- ✅ Autenticação obrigatória
- ✅ Registro de usuário responsável
- ✅ Data/hora automática
- ✅ Proteção de dados (LGPD)
- ✅ Endpoints RESTful
- ✅ Documentação Postman

### ⚠️ Adaptações Necessárias para Adequação Total

Para adequar completamente ao projeto de **Notas Clínicas**, seria necessário:

1. **Adicionar Tabela de Pacientes**
```sql
CREATE TABLE pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    cpf VARCHAR(14) UNIQUE,
    data_nascimento DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

2. **Modificar Tabela de Notas**
```sql
ALTER TABLE notas
ADD COLUMN paciente_id INT AFTER usuario_id,
ADD FOREIGN KEY (paciente_id) REFERENCES pacientes(id);

RENAME TABLE notas TO notas_clinicas;
```

3. **Atualizar Endpoints**
- Adicionar validação de `paciente_id` obrigatório
- Implementar filtro por paciente
- Adicionar campo `anotacao` (renomear `conteudo`)

4. **Implementar Caso de Uso Completo**
- Diagrama de Caso de Uso (médico/enfermeiro gerencia notas)
- DER atualizado com relacionamento paciente
- Classe `NotaClinica` com todos os atributos

---

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 7.4+
- **Banco de Dados:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **API:** REST JSON
- **Segurança:** Sessions, Password Hashing, Prepared Statements

---

## 📚 Referências

- Documentação PHP: https://www.php.net/
- MySQL Documentation: https://dev.mysql.com/doc/
- W3C JSON: https://www.w3.org/TR/json-ld/
- OWASP Security: https://owasp.org/
- LGPD: Lei Geral de Proteção de Dados

---

## 👨‍💻 Autor

**Pedro**
RU: 4572566
Análise e Desenvolvimento de Sistemas
2025

---
