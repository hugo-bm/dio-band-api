# 🚀 API REST de Bandas e Músicas

> ⚡ **Este projeto é uma evolução do projeto "Projeto Laravel: construindo uma API do zero, na LiveCoding da DIO em 06/04".**
> A proposta original foi expandida com foco em boas práticas de mercado, arquitetura limpa, testes automatizados, logging estruturado e preparação para ambientes de produção.

---

## 📋 Sobre o Projeto

Esta API REST foi desenvolvida para gerenciamento de **bandas** e suas respectivas **músicas**, permitindo operações completas de consulta e cadastro com forte validação e rastreabilidade.

A aplicação foi construída utilizando o ecossistema do Laravel, seguindo padrões modernos de desenvolvimento e organização de código.

---

## 🎯 Objetivos

* Fornecer uma API robusta e escalável
* Garantir integridade dos dados com validação avançada
* Implementar observabilidade através de logging estruturado
* Assegurar qualidade com testes automatizados
* Aplicar boas práticas reais utilizadas no mercado

---

## ⚙️ Tecnologias Utilizadas

* PHP >= 8.2
* Laravel >= 9.5
* MySQL (produção) / SQLite (testes)
* PHPUnit (testes automatizados)

---

## 🧱 Arquitetura e Boas Práticas

O projeto foi estruturado com separação clara de responsabilidades:

* **Controllers** → fluxo da aplicação
* **Form Requests** → validação de dados
* **Models** → regras de domínio e relacionamentos
* **Handler** → tratamento centralizado de erros
* **AppLogger** → logging padronizado
* **Seeders & Factories** → dados para testes e ambiente local

Padrões aplicados:

* PSR-12
* RESTful API design
* Eloquent ORM (relacionamentos)
* Paginação nativa do Laravel
* Estrutura pronta para escalabilidade

---

## 🔗 Modelagem

### 🎸 Band

| Campo  | Tipo                   |
| ------ | ---------------------- |
| id     | integer                |
| name   | string (único, máx 60) |
| gender | string (máx 50)        |

---

### 🎵 Song

| Campo        | Tipo             |
| ------------ | ---------------- |
| id           | integer          |
| title        | string (máx 150) |
| album        | string (máx 60)  |
| gender       | string (máx 50)  |
| track_number | integer (> 0)    |
| release_date | date             |
| duration     | integer (ms)     |
| lyrics       | URL              |
| popularity   | integer          |
| band_id      | foreign key      |

---

## 🔌 Endpoints

### 🎸 Bands

| Método | Rota               | Descrição               |
| ------ | ------------------ | ----------------------- |
| GET    | /api/v1/bands      | Lista bandas (paginado) |
| GET    | /api/v1/bands/{id} | Buscar banda            |
| POST   | /api/v1/bands      | Criar banda             |

---

### 🎵 Songs

| Método | Rota               | Descrição                |
| ------ | ------------------ | ------------------------ |
| GET    | /api/v1/songs      | Lista músicas (paginado) |
| GET    | /api/v1/songs/{id} | Buscar música            |
| POST   | /api/v1/songs      | Criar música             |

---

## 🔄 Associação entre entidades

Ao criar uma música, a API recebe:

```json
{
  "band_name": "Linkin Park"
}
```

Internamente:

* O sistema resolve o `band_id`
* Mantém integridade relacional
* Evita exposição de IDs ao cliente

---

## ✅ Validação

* Implementada com **Form Requests**
* Regras robustas (tipos, limites, existência)
* Sanitização de dados (`prepareForValidation`)
* Respostas padronizadas para erros (422)

---

## 📡 Logging

* Logger centralizado via `AppLogger`
* Eventos estruturados:

```
band created
song listed
system error
```

* Contexto automático:

  * IP
  * URL
  * Método HTTP
  * Usuário

---

## ⚠️ Tratamento de Erros

Centralizado no `Handler`:

| Código  | Resposta              |
| ------- | --------------------- |
| 404     | Resource not found    |
| 422     | Validation failed     |
| 403/401 | HTTP error            |
| 500     | Internal server error |

---

## 🧪 Testes Automatizados

* Feature Tests (API)
* Testes de validação
* Testes de erro (404, 422, 500)
* Testes de paginação
* Unit tests (accessors e scopes)


---

## 🌱 Seed de Dados

* Bands pré-definidas (dados realistas)
* Songs relacionadas corretamente
* Suporte a factories para volume de dados

---

## 🚀 Como Executar o Projeto

### 📦 Instalar dependências

```bash
composer install
```

---

### ⚙️ Configurar ambiente

```bash
cp .env.example .env
php artisan key:generate
```

---

### 🗄️ Rodar banco de dados

```bash
php artisan migrate --seed
```

---

### ▶️ Rodar servidor

```bash
php artisan serve
```

---

## 🧪 Rodar testes

```bash
php artisan test
```

---

## 📊 Cobertura de testes

```bash
XDEBUG_MODE=coverage php artisan test --coverage
```

---

## 📌 Diferenciais em relação ao projeto base da DIO

Este projeto vai além da proposta original ao incluir:

* Validação avançada com Form Requests
* Logging estruturado e centralizado
* Tratamento global de erros
* Testes automatizados com cobertura relevante
* Seeds com dados consistentes
* Sanitização de dados
* Arquitetura preparada para produção

---

## 📎 Próximos Passos

* Autenticação (Laravel Sanctum)
* API Resources
* Filtros avançados
* CI/CD
