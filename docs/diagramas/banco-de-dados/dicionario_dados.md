# Vértice — Dicionário de dados

O [modelo físico](README.md) do Vértice utiliza PostgreSQL 18.4. O esquema contém 66 tabelas, 909 colunas, 160 chaves estrangeiras, 66 chaves primárias, 38 restrições `UNIQUE` e 89 índices declarados separadamente.

As tabelas usam **PK** para chave primária, **FK** para chave estrangeira e **UQ** para unicidade de uma coluna. As restrições compostas e os índices aparecem abaixo de cada tabela. A nulabilidade e os valores padrão descrevem as restrições físicas do banco.

O esquema de origem `vertice_schema.sql` tem SHA-256 `cd51be4450c1571f76b3abbfe269a1ba2bcc957c423fdd91157b9874d653d971`.

## Empresa e configurações

### `companies`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.companies_id_seq'::regclass)` | — |
| `name` | `character varying(255)` | — | Não | — | — |
| `slug` | `character varying(255)` | UQ | Não | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `companies_slug_unique`: slug.

### `company_settings`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.company_settings_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK / UQ | Não | — | `companies.id` |
| `status` | `character varying(255)` | — | Não | `'active'::character varying` | — |
| `timezone` | `character varying(255)` | — | Não | `'America/Sao_Paulo'::character varying` | — |
| `locale` | `character varying(255)` | — | Não | `'pt_BR'::character varying` | — |
| `currency` | `character varying(3)` | — | Não | `'BRL'::character varying` | — |
| `default_attendance_mode` | `character varying(255)` | — | Não | `'manual'::character varying` | — |
| `settings` | `json` | — | Sim | — | — |
| `onboarding_completed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `company_settings_company_id_unique`: company_id.

### `restaurant_profiles`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.restaurant_profiles_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK / UQ | Não | — | `companies.id` |
| `display_name` | `character varying(255)` | — | Não | — | — |
| `legal_name` | `character varying(255)` | — | Sim | — | — |
| `document` | `character varying(255)` | — | Sim | — | — |
| `contact_email` | `character varying(255)` | — | Sim | — | — |
| `contact_phone` | `character varying(255)` | — | Sim | — | — |
| `website` | `character varying(255)` | — | Sim | — | — |
| `description` | `text` | — | Sim | — | — |
| `address_line` | `character varying(255)` | — | Sim | — | — |
| `address_number` | `character varying(255)` | — | Sim | — | — |
| `address_complement` | `character varying(255)` | — | Sim | — | — |
| `district` | `character varying(255)` | — | Sim | — | — |
| `city` | `character varying(255)` | — | Sim | — | — |
| `state` | `character varying(2)` | — | Sim | — | — |
| `postal_code` | `character varying(255)` | — | Sim | — | — |
| `country_code` | `character varying(2)` | — | Não | `'BR'::character varying` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `responsible_name` | `character varying(255)` | — | Sim | — | — |
| `logo_path` | `character varying(255)` | — | Sim | — | — |

**PK:** id.
- UNIQUE `restaurant_profiles_company_id_unique`: company_id.

### `operating_hours`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.operating_hours_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `weekday` | `smallint` | — | Não | — | — |
| `opens_at` | `time(0) without time zone` | — | Sim | — | — |
| `closes_at` | `time(0) without time zone` | — | Sim | — | — |
| `is_open` | `boolean` | — | Não | `false` | — |
| `notes` | `character varying(255)` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `operating_hours_company_id_weekday_unique`: company_id, weekday.

### `operating_hour_exceptions`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.operating_hour_exceptions_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `date` | `date` | — | Não | — | — |
| `is_open` | `boolean` | — | Não | `false` | — |
| `opens_at` | `time(0) without time zone` | — | Sim | — | — |
| `closes_at` | `time(0) without time zone` | — | Sim | — | — |
| `notes` | `character varying(255)` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `operating_hour_exceptions_company_id_date_unique`: company_id, date.

### `support_tickets`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.support_tickets_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `user_id` | `bigint` | FK | Não | — | `users.id` |
| `related_order_id` | `bigint` | FK | Sim | — | `orders.id` |
| `related_customer_id` | `bigint` | FK | Sim | — | `customers.id` |
| `code` | `character varying(255)` | UQ | Não | — | — |
| `category` | `character varying(40)` | — | Não | — | — |
| `subject` | `character varying(180)` | — | Não | — | — |
| `description` | `text` | — | Não | — | — |
| `priority` | `character varying(20)` | — | Não | `'normal'::character varying` | — |
| `status` | `character varying(20)` | — | Não | `'open'::character varying` | — |
| `current_route` | `character varying(80)` | — | Sim | — | — |
| `technical_context` | `json` | — | Sim | — | — |
| `email_delivery_status` | `character varying(30)` | — | Não | `'not_configured'::character varying` | — |
| `email_delivery_failed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `support_tickets_code_unique`: code.
- INDEX `support_tickets_company_id_user_id_created_at_index`: `USING btree (company_id, user_id, created_at)`.

## Autenticação e autorização

### `users`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.users_id_seq'::regclass)` | — |
| `name` | `character varying(255)` | — | Não | — | — |
| `email` | `character varying(255)` | UQ | Não | — | — |
| `email_verified_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `password` | `character varying(255)` | — | Não | — | — |
| `remember_token` | `character varying(100)` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `two_factor_secret` | `text` | — | Sim | — | — |
| `two_factor_recovery_codes` | `text` | — | Sim | — | — |
| `two_factor_confirmed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `company_id` | `bigint` | FK | Sim | — | `companies.id` |
| `phone` | `character varying(255)` | — | Sim | — | — |
| `job_title` | `character varying(255)` | — | Sim | — | — |
| `avatar_path` | `character varying(255)` | — | Sim | — | — |
| `can_be_seller` | `boolean` | — | Não | `false` | — |
| `is_active` | `boolean` | — | Não | `true` | — |

**PK:** id.
- UNIQUE `users_email_unique`: email.
- INDEX `users_company_active_index`: `USING btree (company_id, is_active)`.
- INDEX `users_company_seller_eligibility_index`: `USING btree (company_id, can_be_seller)`.

### `roles`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.roles_id_seq'::regclass)` | — |
| `name` | `character varying(255)` | UQ | Não | — | — |
| `label` | `character varying(255)` | — | Não | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `roles_name_unique`: name.

### `permissions`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.permissions_id_seq'::regclass)` | — |
| `name` | `character varying(255)` | UQ | Não | — | — |
| `label` | `character varying(255)` | — | Não | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `permissions_name_unique`: name.

### `permission_role`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `permission_id` | `bigint` | PK / FK | Não | — | `permissions.id` |
| `role_id` | `bigint` | PK / FK | Não | — | `roles.id` |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** permission_id, role_id.

### `permission_user`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `permission_id` | `bigint` | PK / FK | Não | — | `permissions.id` |
| `user_id` | `bigint` | PK / FK | Não | — | `users.id` |
| `granted` | `boolean` | — | Não | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** permission_id, user_id.

### `role_user`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `role_id` | `bigint` | PK / FK | Não | — | `roles.id` |
| `user_id` | `bigint` | PK / FK | Não | — | `users.id` |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** role_id, user_id.

### `passkeys`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.passkeys_id_seq'::regclass)` | — |
| `user_id` | `bigint` | FK | Não | — | `users.id` |
| `name` | `character varying(255)` | — | Não | — | — |
| `credential_id` | `character varying(255)` | UQ | Não | — | — |
| `credential` | `json` | — | Não | — | — |
| `last_used_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `passkeys_credential_id_unique`: credential_id.
- INDEX `passkeys_user_id_index`: `USING btree (user_id)`.

### `password_reset_tokens`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `email` | `character varying(255)` | PK | Não | — | — |
| `token` | `character varying(255)` | — | Não | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** email.

### `sessions`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `character varying(255)` | PK | Não | — | — |
| `user_id` | `bigint` | — | Sim | — | — |
| `ip_address` | `character varying(45)` | — | Sim | — | — |
| `user_agent` | `text` | — | Sim | — | — |
| `payload` | `text` | — | Não | — | — |
| `last_activity` | `integer` | — | Não | — | — |

**PK:** id.
- INDEX `sessions_last_activity_index`: `USING btree (last_activity)`.
- INDEX `sessions_user_id_index`: `USING btree (user_id)`.

## CRM e atendimento

### `customers`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.customers_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `name` | `character varying(255)` | — | Não | — | — |
| `phone` | `character varying(255)` | — | Sim | — | — |
| `email` | `character varying(255)` | — | Sim | — | — |
| `notes` | `text` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `credit_balance_cents` | `integer` | — | Não | `0` | — |
| `credit_currency` | `character varying(3)` | — | Não | `'BRL'::character varying` | — |
| `whatsapp_id` | `character varying(255)` | — | Sim | — | — |
| `whatsapp_profile_name` | `character varying(255)` | — | Sim | — | — |
| `source_channel` | `character varying(255)` | — | Não | `'manual'::character varying` | — |
| `last_whatsapp_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `customers_company_whatsapp_unique`: company_id, whatsapp_id.
- INDEX `customers_company_credit_balance_index`: `USING btree (company_id, credit_balance_cents)`.
- INDEX `customers_company_last_whatsapp_index`: `USING btree (company_id, last_whatsapp_at)`.

### `customer_addresses`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.customer_addresses_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `customer_id` | `bigint` | FK | Sim | — | `customers.id` |
| `label` | `character varying(255)` | — | Sim | — | — |
| `recipient_name` | `character varying(255)` | — | Sim | — | — |
| `recipient_phone` | `character varying(255)` | — | Sim | — | — |
| `postal_code` | `character varying(255)` | — | Sim | — | — |
| `street` | `character varying(255)` | — | Sim | — | — |
| `number` | `character varying(255)` | — | Sim | — | — |
| `complement` | `character varying(255)` | — | Sim | — | — |
| `neighborhood` | `character varying(255)` | — | Sim | — | — |
| `city` | `character varying(255)` | — | Sim | — | — |
| `state` | `character varying(255)` | — | Sim | — | — |
| `country_code` | `character varying(2)` | — | Não | `'BR'::character varying` | — |
| `reference` | `character varying(255)` | — | Sim | — | — |
| `latitude` | `numeric(10,7)` | — | Sim | — | — |
| `longitude` | `numeric(10,7)` | — | Sim | — | — |
| `is_default` | `boolean` | — | Não | `false` | — |
| `metadata` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `customer_addresses_company_customer_index`: `USING btree (company_id, customer_id)`.
- INDEX `customer_addresses_company_default_index`: `USING btree (company_id, is_default)`.
- UNIQUE INDEX `customer_addresses_one_default_per_customer`: `USING btree (customer_id) WHERE ((is_default = true) AND (customer_id IS NOT NULL))`.

### `conversations`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.conversations_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `customer_id` | `bigint` | FK | Não | — | `customers.id` |
| `channel` | `character varying(255)` | — | Não | `'whatsapp'::character varying` | — |
| `status` | `character varying(255)` | — | Não | `'open'::character varying` | — |
| `started_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `closed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `automation_mode` | `character varying(255)` | — | Não | `'assisted'::character varying` | — |
| `automation_status` | `character varying(255)` | — | Não | `'active'::character varying` | — |
| `human_review_required` | `boolean` | — | Não | `false` | — |
| `manual_takeover_reason` | `text` | — | Sim | — | — |
| `manual_takeover_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `manual_takeover_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `automation_paused_until` | `timestamp(0) without time zone` | — | Sim | — | — |
| `last_ai_suggestion_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `ai_context_summary` | `text` | — | Sim | — | — |
| `active_order_id` | `bigint` | FK | Sim | — | `orders.id` |
| `whatsapp_identifier` | `character varying(255)` | — | Sim | — | — |
| `whatsapp_profile_name` | `character varying(255)` | — | Sim | — | — |
| `assigned_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `unread_count` | `integer` | — | Não | `0` | — |
| `automation_version` | `integer` | — | Não | `0` | — |
| `last_message_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `last_customer_message_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `last_business_message_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `ai_paused_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `handoff_reason` | `text` | — | Sim | — | — |
| `pinned_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `pinned_by_user_id` | `bigint` | FK | Sim | — | `users.id` |

**PK:** id.
- INDEX `conversations_company_automation_index`: `USING btree (company_id, automation_mode, automation_status)`.
- INDEX `conversations_company_mode_last_message_index`: `USING btree (company_id, automation_mode, last_message_at)`.
- INDEX `conversations_company_pinned_activity_index`: `USING btree (company_id, pinned_at, last_message_at)`.
- INDEX `conversations_company_status_last_message_index`: `USING btree (company_id, status, last_message_at)`.
- INDEX `conversations_company_whatsapp_identifier_index`: `USING btree (company_id, whatsapp_identifier)`.

### `messages`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.messages_id_seq'::regclass)` | — |
| `conversation_id` | `bigint` | FK | Não | — | `conversations.id` |
| `sender` | `character varying(255)` | — | Não | — | — |
| `content` | `text` | — | Não | — | — |
| `type` | `character varying(255)` | — | Não | `'text'::character varying` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `provider` | `character varying(255)` | — | Sim | — | — |
| `external_message_id` | `character varying(255)` | — | Sim | — | — |
| `external_sender_id` | `character varying(255)` | — | Sim | — | — |
| `external_recipient_id` | `character varying(255)` | — | Sim | — | — |
| `delivery_status` | `character varying(255)` | — | Sim | — | — |
| `metadata` | `json` | — | Sim | — | — |
| `received_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `sent_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `direction` | `character varying(255)` | — | Sim | — | — |
| `sender_type` | `character varying(255)` | — | Sim | — | — |
| `reply_to_message_id` | `bigint` | FK | Sim | — | `messages.id` |
| `delivered_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `read_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `failed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `error_code` | `character varying(255)` | — | Sim | — | — |
| `pinned_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `pinned_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `hidden_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `hidden_by_user_id` | `bigint` | FK | Sim | — | `users.id` |

**PK:** id.
- UNIQUE `messages_provider_external_id_unique`: provider, external_message_id.
- INDEX `messages_conversation_created_index`: `USING btree (conversation_id, created_at)`.
- INDEX `messages_conversation_hidden_index`: `USING btree (conversation_id, hidden_at)`.
- INDEX `messages_conversation_pinned_index`: `USING btree (conversation_id, pinned_at)`.
- INDEX `messages_provider_external_id_index`: `USING btree (provider, external_message_id)`.

### `conversation_quick_replies`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.conversation_quick_replies_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `title` | `character varying(120)` | — | Não | — | — |
| `shortcut` | `character varying(60)` | — | Não | — | — |
| `body` | `text` | — | Não | — | — |
| `category` | `character varying(60)` | — | Não | — | — |
| `is_active` | `boolean` | — | Não | `true` | — |
| `display_order` | `integer` | — | Não | `0` | — |
| `created_by` | `bigint` | FK | Sim | — | `users.id` |
| `updated_by` | `bigint` | FK | Sim | — | `users.id` |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `conversation_quick_replies_company_shortcut_unique`: company_id, shortcut.
- INDEX `conversation_quick_replies_company_active_order_index`: `USING btree (company_id, is_active, display_order)`.

### `conversation_alerts`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.conversation_alerts_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `conversation_id` | `bigint` | FK | Sim | — | `conversations.id` |
| `order_id` | `bigint` | FK | Sim | — | `orders.id` |
| `message_id` | `bigint` | FK | Sim | — | `messages.id` |
| `payment_id` | `bigint` | FK | Sim | — | `payments.id` |
| `payment_proof_id` | `bigint` | FK | Sim | — | `payment_proofs.id` |
| `type` | `character varying(255)` | — | Não | — | — |
| `severity` | `character varying(255)` | — | Não | `'info'::character varying` | — |
| `title` | `character varying(255)` | — | Não | — | — |
| `message` | `text` | — | Sim | — | — |
| `deduplication_key` | `character varying(255)` | — | Sim | — | — |
| `status` | `character varying(255)` | — | Não | `'open'::character varying` | — |
| `assigned_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `acknowledged_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `acknowledged_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `resolved_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `resolved_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `metadata` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `conversation_alerts_company_dedupe_unique`: company_id, deduplication_key.
- INDEX `conversation_alerts_company_status_severity_index`: `USING btree (company_id, status, severity)`.
- INDEX `conversation_alerts_conversation_status_index`: `USING btree (conversation_id, status)`.

## Inteligência artificial e WhatsApp

### `ai_automation_settings`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.ai_automation_settings_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `provider` | `character varying(255)` | — | Não | `'fake'::character varying` | — |
| `default_mode` | `character varying(255)` | — | Não | `'assisted'::character varying` | — |
| `automation_enabled` | `boolean` | — | Não | `true` | — |
| `allow_auto_send` | `boolean` | — | Não | `false` | — |
| `require_human_confirmation_for_ambiguous` | `boolean` | — | Não | `true` | — |
| `require_human_confirmation_for_payments` | `boolean` | — | Não | `true` | — |
| `n8n_webhook_path` | `character varying(255)` | — | Sim | — | — |
| `status` | `character varying(255)` | — | Não | `'active'::character varying` | — |
| `settings` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `ai_automation_settings_company_provider_unique`: company_id, provider.

### `ai_response_suggestions`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.ai_response_suggestions_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `conversation_id` | `bigint` | FK | Não | — | `conversations.id` |
| `message_id` | `bigint` | FK | Sim | — | `messages.id` |
| `requested_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `reviewed_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `provider` | `character varying(255)` | — | Não | `'fake'::character varying` | — |
| `suggestion_type` | `character varying(255)` | — | Não | `'reply'::character varying` | — |
| `status` | `character varying(255)` | — | Não | `'suggested'::character varying` | — |
| `prompt_summary` | `text` | — | Sim | — | — |
| `suggested_text` | `text` | — | Não | — | — |
| `confidence_score` | `numeric(5,2)` | — | Sim | — | — |
| `requires_human_confirmation` | `boolean` | — | Não | `true` | — |
| `ambiguity_reason` | `character varying(255)` | — | Sim | — | — |
| `safety_notes` | `text` | — | Sim | — | — |
| `metadata` | `json` | — | Sim | — | — |
| `requested_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `reviewed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `approved_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `rejected_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `ai_suggestions_company_provider_status_index`: `USING btree (company_id, provider, status)`.
- INDEX `ai_suggestions_conversation_status_index`: `USING btree (conversation_id, status)`.

### `automation_events`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.automation_events_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `conversation_id` | `bigint` | FK | Sim | — | `conversations.id` |
| `order_id` | `bigint` | FK | Sim | — | `orders.id` |
| `message_id` | `bigint` | FK | Sim | — | `messages.id` |
| `ai_response_suggestion_id` | `bigint` | FK | Sim | — | `ai_response_suggestions.id` |
| `created_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `provider` | `character varying(255)` | — | Não | `'fake'::character varying` | — |
| `event_type` | `character varying(255)` | — | Não | — | — |
| `status` | `character varying(255)` | — | Não | `'recorded'::character varying` | — |
| `requires_human_confirmation` | `boolean` | — | Não | `false` | — |
| `payload` | `json` | — | Sim | — | — |
| `response_payload` | `json` | — | Sim | — | — |
| `error_message` | `text` | — | Sim | — | — |
| `dispatched_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `processed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `automation_events_company_type_status_index`: `USING btree (company_id, event_type, status)`.
- INDEX `automation_events_conversation_type_index`: `USING btree (conversation_id, event_type)`.

### `whatsapp_accounts`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.whatsapp_accounts_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `provider` | `character varying(255)` | — | Não | `'fake'::character varying` | — |
| `name` | `character varying(255)` | — | Não | — | — |
| `phone_number_id` | `character varying(255)` | — | Sim | — | — |
| `business_account_id` | `character varying(255)` | — | Sim | — | — |
| `display_phone_number` | `character varying(255)` | — | Sim | — | — |
| `status` | `character varying(255)` | — | Não | `'disconnected'::character varying` | — |
| `connection_status_message` | `text` | — | Sim | — | — |
| `is_default` | `boolean` | — | Não | `false` | — |
| `webhook_verified_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `last_webhook_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `connected_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `settings` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `whatsapp_accounts_company_provider_status_index`: `USING btree (company_id, provider, status)`.

### `whatsapp_webhook_events`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.whatsapp_webhook_events_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Sim | — | `companies.id` |
| `whatsapp_account_id` | `bigint` | FK | Sim | — | `whatsapp_accounts.id` |
| `provider` | `character varying(255)` | — | Não | `'meta_cloud'::character varying` | — |
| `event_type` | `character varying(255)` | — | Não | `'webhook'::character varying` | — |
| `provider_event_id` | `character varying(255)` | — | Sim | — | — |
| `status` | `character varying(255)` | — | Não | `'received'::character varying` | — |
| `request_method` | `character varying(255)` | — | Sim | — | — |
| `signature_present` | `boolean` | — | Não | `false` | — |
| `source_ip_hash` | `character varying(255)` | — | Sim | — | — |
| `raw_payload` | `json` | — | Sim | — | — |
| `sanitized_payload` | `json` | — | Sim | — | — |
| `error_message` | `text` | — | Sim | — | — |
| `received_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `processed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `deduplication_key` | `character varying(255)` | — | Sim | — | — |

**PK:** id.
- UNIQUE `whatsapp_events_provider_dedupe_unique`: provider, deduplication_key.
- INDEX `whatsapp_webhook_events_company_status_index`: `USING btree (company_id, status)`.
- INDEX `whatsapp_webhook_events_provider_type_index`: `USING btree (provider, event_type)`.

### `whatsapp_media_files`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.whatsapp_media_files_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `whatsapp_account_id` | `bigint` | FK | Sim | — | `whatsapp_accounts.id` |
| `message_id` | `bigint` | FK | Sim | — | `messages.id` |
| `whatsapp_webhook_event_id` | `bigint` | FK | Sim | — | `whatsapp_webhook_events.id` |
| `provider` | `character varying(255)` | — | Não | `'meta_cloud'::character varying` | — |
| `provider_media_id` | `character varying(255)` | — | Sim | — | — |
| `media_type` | `character varying(255)` | — | Não | `'unknown'::character varying` | — |
| `mime_type` | `character varying(255)` | — | Sim | — | — |
| `sha256` | `character varying(255)` | — | Sim | — | — |
| `storage_disk` | `character varying(255)` | — | Sim | — | — |
| `file_path` | `character varying(255)` | — | Sim | — | — |
| `status` | `character varying(255)` | — | Não | `'received'::character varying` | — |
| `metadata` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `original_filename` | `character varying(255)` | — | Sim | — | — |
| `size_bytes` | `bigint` | — | Sim | — | — |
| `checksum` | `character varying(255)` | — | Sim | — | — |
| `url_expires_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `whatsapp_media_company_status_index`: `USING btree (company_id, status)`.
- INDEX `whatsapp_media_provider_media_index`: `USING btree (provider, provider_media_id)`.

### `whatsapp_message_deliveries`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.whatsapp_message_deliveries_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `whatsapp_account_id` | `bigint` | FK | Sim | — | `whatsapp_accounts.id` |
| `conversation_id` | `bigint` | FK | Sim | — | `conversations.id` |
| `message_id` | `bigint` | FK | Sim | — | `messages.id` |
| `provider` | `character varying(255)` | — | Não | `'fake'::character varying` | — |
| `provider_message_id` | `character varying(255)` | — | Sim | — | — |
| `direction` | `character varying(255)` | — | Não | `'outbound'::character varying` | — |
| `message_type` | `character varying(255)` | — | Não | `'text'::character varying` | — |
| `recipient` | `character varying(255)` | — | Sim | — | — |
| `sender` | `character varying(255)` | — | Sim | — | — |
| `status` | `character varying(255)` | — | Não | `'queued'::character varying` | — |
| `content_preview` | `character varying(500)` | — | Sim | — | — |
| `safe_payload` | `json` | — | Sim | — | — |
| `sent_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `delivered_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `read_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `failed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `error_message` | `text` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `whatsapp_deliveries_company_status_index`: `USING btree (company_id, status)`.
- INDEX `whatsapp_deliveries_provider_message_index`: `USING btree (provider, provider_message_id)`.

### `whatsapp_sticker_favorites`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.whatsapp_sticker_favorites_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `content_hash` | `character varying(128)` | — | Não | — | — |
| `whatsapp_media_file_id` | `bigint` | FK | Sim | — | `whatsapp_media_files.id` |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `whatsapp_sticker_favorites_company_hash_unique`: company_id, content_hash.

## Catálogo e composição de produtos

### `products`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.products_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `category_id` | `bigint` | FK | Não | — | `product_categories.id` |
| `name` | `character varying(255)` | — | Não | — | — |
| `slug` | `character varying(255)` | — | Não | — | — |
| `product_type` | `character varying(255)` | — | Não | `'product'::character varying` | — |
| `menu_rule_code` | `character varying(255)` | — | Sim | — | — |
| `description` | `text` | — | Sim | — | — |
| `base_price_cents` | `integer` | — | Sim | — | — |
| `currency` | `character varying(3)` | — | Não | `'BRL'::character varying` | — |
| `is_active` | `boolean` | — | Não | `true` | — |
| `is_available_by_default` | `boolean` | — | Não | `true` | — |
| `allows_item_notes` | `boolean` | — | Não | `true` | — |
| `notes_hint` | `text` | — | Sim | — | — |
| `composition_rules` | `json` | — | Sim | — | — |
| `metadata` | `json` | — | Sim | — | — |
| `display_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `products_company_slug_unique`: company_id, slug.
- INDEX `products_company_active_available_index`: `USING btree (company_id, is_active, is_available_by_default)`.

### `product_categories`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.product_categories_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `name` | `character varying(255)` | — | Não | — | — |
| `slug` | `character varying(255)` | — | Não | — | — |
| `category_type` | `character varying(255)` | — | Não | `'general'::character varying` | — |
| `description` | `text` | — | Sim | — | — |
| `display_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `is_active` | `boolean` | — | Não | `true` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `product_categories_company_slug_unique`: company_id, slug.

### `product_options`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.product_options_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `product_id` | `bigint` | FK | Sim | — | `products.id` |
| `name` | `character varying(255)` | — | Não | — | — |
| `slug` | `character varying(255)` | — | Não | — | — |
| `option_type` | `character varying(255)` | — | Não | `'addon'::character varying` | — |
| `group_code` | `character varying(255)` | — | Sim | — | — |
| `price_delta_cents` | `integer` | — | Não | `0` | — |
| `max_quantity` | `smallint` | — | Sim | — | — |
| `is_required` | `boolean` | — | Não | `false` | — |
| `is_active` | `boolean` | — | Não | `true` | — |
| `rules` | `json` | — | Sim | — | — |
| `display_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `product_options_lookup_index`: `USING btree (company_id, product_id, option_type)`.

### `product_option_groups`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.product_option_groups_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `product_id` | `bigint` | FK | Não | — | `products.id` |
| `code` | `character varying(255)` | — | Não | — | — |
| `label` | `character varying(255)` | — | Não | — | — |
| `selection_mode` | `character varying(255)` | — | Não | — | — |
| `selection_actor` | `character varying(255)` | — | Não | — | — |
| `is_required` | `boolean` | — | Não | `false` | — |
| `min_choices` | `smallint` | — | Sim | — | — |
| `max_choices` | `smallint` | — | Sim | — | — |
| `min_quantity` | `smallint` | — | Sim | — | — |
| `max_quantity` | `smallint` | — | Sim | — | — |
| `same_component_only` | `boolean` | — | Não | `false` | — |
| `included_in_base_price` | `boolean` | — | Não | `true` | — |
| `display_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `product_option_groups_product_code_unique`: product_id, code.
- INDEX `product_option_groups_company_product_order_index`: `USING btree (company_id, product_id, display_order)`.

### `product_group_components`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.product_group_components_id_seq'::regclass)` | — |
| `product_option_group_id` | `bigint` | FK | Não | — | `product_option_groups.id` |
| `menu_component_id` | `bigint` | FK | Não | — | `menu_components.id` |
| `price_delta_cents` | `integer` | — | Não | `0` | — |
| `final_price_cents` | `integer` | — | Sim | — | — |
| `included_quantity` | `smallint` | — | Sim | — | — |
| `is_default` | `boolean` | — | Não | `false` | — |
| `is_active` | `boolean` | — | Não | `true` | — |
| `requires_confirmation` | `boolean` | — | Não | `false` | — |
| `display_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `product_group_components_group_component_unique`: product_option_group_id, menu_component_id.
- INDEX `product_group_components_component_active_index`: `USING btree (menu_component_id, is_active)`.
- INDEX `product_group_components_group_order_index`: `USING btree (product_option_group_id, display_order)`.

### `product_group_products`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.product_group_products_id_seq'::regclass)` | — |
| `product_option_group_id` | `bigint` | FK | Não | — | `product_option_groups.id` |
| `selectable_product_id` | `bigint` | FK | Não | — | `products.id` |
| `price_delta_cents` | `integer` | — | Não | `0` | — |
| `final_price_cents` | `integer` | — | Sim | — | — |
| `included_quantity` | `smallint` | — | Sim | — | — |
| `is_default` | `boolean` | — | Não | `false` | — |
| `is_active` | `boolean` | — | Não | `true` | — |
| `requires_confirmation` | `boolean` | — | Não | `false` | — |
| `display_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `product_group_products_group_product_unique`: product_option_group_id, selectable_product_id.
- INDEX `product_group_products_group_order_index`: `USING btree (product_option_group_id, display_order)`.
- INDEX `product_group_products_product_active_index`: `USING btree (selectable_product_id, is_active)`.

### `menu_components`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.menu_components_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `name` | `character varying(255)` | — | Não | — | — |
| `slug` | `character varying(255)` | — | Não | — | — |
| `component_type` | `character varying(255)` | — | Não | — | — |
| `description` | `text` | — | Sim | — | — |
| `default_price_delta_cents` | `integer` | — | Não | `0` | — |
| `is_active` | `boolean` | — | Não | `true` | — |
| `display_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `menu_components_company_slug_unique`: company_id, slug.
- INDEX `menu_components_company_type_active_index`: `USING btree (company_id, component_type, is_active)`.

### `combo_items`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.combo_items_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `combo_product_id` | `bigint` | FK | Não | — | `products.id` |
| `included_product_id` | `bigint` | FK | Não | — | `products.id` |
| `quantity` | `smallint` | — | Não | `'1'::smallint` | — |
| `price_behavior` | `character varying(255)` | — | Não | — | — |
| `price_delta_cents` | `integer` | — | Não | `0` | — |
| `print_mode` | `character varying(255)` | — | Não | — | — |
| `display_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `combo_items_combo_included_unique`: combo_product_id, included_product_id.
- CHECK: `CONSTRAINT combo_items_not_self_referencing CHECK ((combo_product_id <> included_product_id))`.
- CHECK: `CONSTRAINT combo_items_quantity_positive CHECK ((quantity > 0))`.
- INDEX `combo_items_combo_order_index`: `USING btree (combo_product_id, display_order)`.
- INDEX `combo_items_company_index`: `USING btree (company_id)`.
- INDEX `combo_items_display_order_index`: `USING btree (display_order)`.
- INDEX `combo_items_included_product_index`: `USING btree (included_product_id)`.

### `product_service_days`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.product_service_days_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `product_id` | `bigint` | FK | Não | — | `products.id` |
| `service_day` | `character varying(255)` | — | Não | — | — |
| `is_active` | `boolean` | — | Não | `true` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `product_service_days_company_product_day_unique`: company_id, product_id, service_day.
- INDEX `product_service_days_company_day_active_index`: `USING btree (company_id, service_day, is_active)`.
- INDEX `product_service_days_product_active_index`: `USING btree (product_id, is_active)`.

## Cardápio semanal e disponibilidade

### `weekly_menus`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.weekly_menus_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `name` | `character varying(255)` | — | Não | — | — |
| `slug` | `character varying(255)` | — | Não | — | — |
| `starts_on` | `date` | — | Sim | — | — |
| `ends_on` | `date` | — | Sim | — | — |
| `is_active` | `boolean` | — | Não | `true` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `weekly_menus_company_slug_unique`: company_id, slug.

### `weekly_menu_items`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.weekly_menu_items_id_seq'::regclass)` | — |
| `weekly_menu_id` | `bigint` | FK | Não | — | `weekly_menus.id` |
| `product_id` | `bigint` | FK | Não | — | `products.id` |
| `service_day` | `character varying(255)` | — | Não | `'everyday'::character varying` | — |
| `is_available_by_default` | `boolean` | — | Não | `true` | — |
| `notes` | `text` | — | Sim | — | — |
| `display_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `weekly_menu_product_day_unique`: weekly_menu_id, product_id, service_day.

### `weekly_menu_component_items`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.weekly_menu_component_items_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `weekly_menu_id` | `bigint` | FK | Não | — | `weekly_menus.id` |
| `service_day` | `character varying(255)` | — | Não | — | — |
| `section` | `character varying(255)` | — | Não | — | — |
| `menu_component_id` | `bigint` | FK | Não | — | `menu_components.id` |
| `is_active` | `boolean` | — | Não | `true` | — |
| `display_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `notes` | `text` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `weekly_menu_component_item_unique`: weekly_menu_id, service_day, section, menu_component_id.
- INDEX `weekly_menu_component_items_company_index`: `USING btree (company_id)`.
- INDEX `weekly_menu_component_items_lookup_index`: `USING btree (weekly_menu_id, service_day, section, is_active)`.

### `daily_component_availability`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.daily_component_availability_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `menu_component_id` | `bigint` | FK | Não | — | `menu_components.id` |
| `availability_date` | `date` | — | Não | — | — |
| `status` | `character varying(255)` | — | Não | — | — |
| `reason` | `text` | — | Sim | — | — |
| `replacement_component_id` | `bigint` | FK | Sim | — | `menu_components.id` |
| `marked_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `daily_component_availability_unique`: company_id, menu_component_id, availability_date.
- CHECK: `CONSTRAINT daily_component_availability_replacement_not_self CHECK (((replacement_component_id IS NULL) OR (replacement_component_id <> menu_component_id)))`.
- INDEX `daily_component_availability_company_date_index`: `USING btree (company_id, availability_date)`.
- INDEX `daily_component_availability_component_date_index`: `USING btree (menu_component_id, availability_date)`.
- INDEX `daily_component_availability_status_index`: `USING btree (status)`.

### `daily_menu_component_adjustments`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.daily_menu_component_adjustments_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `availability_date` | `date` | — | Não | — | — |
| `menu_component_id` | `bigint` | FK | Não | — | `menu_components.id` |
| `section` | `character varying(255)` | — | Não | — | — |
| `action` | `character varying(255)` | — | Não | — | — |
| `display_order` | `smallint` | — | Sim | — | — |
| `notes` | `text` | — | Sim | — | — |
| `marked_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `daily_menu_component_adjustment_unique`: company_id, availability_date, menu_component_id, section.
- INDEX `daily_menu_component_adjustments_company_date_action_index`: `USING btree (company_id, availability_date, action)`.
- INDEX `daily_menu_component_adjustments_component_date_index`: `USING btree (menu_component_id, availability_date)`.

### `daily_menu_option_overrides`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.daily_menu_option_overrides_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `product_option_id` | `bigint` | FK | Não | — | `product_options.id` |
| `availability_date` | `date` | — | Não | — | — |
| `status` | `character varying(255)` | — | Não | `'available'::character varying` | — |
| `reason` | `text` | — | Sim | — | — |
| `marked_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `daily_menu_option_date_unique`: company_id, product_option_id, availability_date.
- INDEX `daily_menu_option_lookup_index`: `USING btree (company_id, availability_date, status)`.

### `daily_menu_overrides`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.daily_menu_overrides_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `product_id` | `bigint` | FK | Não | — | `products.id` |
| `availability_date` | `date` | — | Não | — | — |
| `status` | `character varying(255)` | — | Não | `'available'::character varying` | — |
| `reason` | `text` | — | Sim | — | — |
| `replacement_product_id` | `bigint` | FK | Sim | — | `products.id` |
| `marked_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `daily_menu_product_date_unique`: company_id, product_id, availability_date.
- INDEX `daily_menu_lookup_index`: `USING btree (company_id, availability_date, status)`.

### `daily_product_component_overrides`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.daily_product_component_overrides_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `product_id` | `bigint` | FK | Não | — | `products.id` |
| `menu_component_id` | `bigint` | FK | Não | — | `menu_components.id` |
| `availability_date` | `date` | — | Não | — | — |
| `status` | `character varying(255)` | — | Não | — | — |
| `reason` | `text` | — | Sim | — | — |
| `marked_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `daily_product_component_override_unique`: company_id, product_id, menu_component_id, availability_date.
- INDEX `daily_product_component_overrides_company_date_index`: `USING btree (company_id, availability_date)`.
- INDEX `daily_product_component_overrides_component_date_index`: `USING btree (menu_component_id, availability_date)`.
- INDEX `daily_product_component_overrides_product_date_index`: `USING btree (product_id, availability_date)`.
- INDEX `daily_product_component_overrides_status_index`: `USING btree (status)`.

## Pedidos e vendas

### `orders`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.orders_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `payer_customer_id` | `bigint` | FK | Sim | — | `customers.id` |
| `conversation_id` | `bigint` | FK | Sim | — | `conversations.id` |
| `created_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `recurring_order_reference_id` | `bigint` | FK | Sim | — | `orders.id` |
| `order_date` | `date` | — | Não | — | — |
| `daily_sequence` | `integer` | — | Não | — | — |
| `code` | `character varying(255)` | — | Não | — | — |
| `status` | `character varying(255)` | — | Não | `'draft'::character varying` | — |
| `origin_channel` | `character varying(255)` | — | Não | `'manual'::character varying` | — |
| `entry_mode` | `character varying(255)` | — | Não | `'manual'::character varying` | — |
| `fulfillment_type` | `character varying(255)` | — | Sim | — | — |
| `priority` | `character varying(255)` | — | Não | `'normal'::character varying` | — |
| `is_manual` | `boolean` | — | Não | `false` | — |
| `is_fragmented` | `boolean` | — | Não | `false` | — |
| `customer_confirmation_required` | `boolean` | — | Não | `true` | — |
| `human_review_required` | `boolean` | — | Não | `true` | — |
| `recurrence_requested` | `boolean` | — | Não | `false` | — |
| `recurrence_note` | `text` | — | Sim | — | — |
| `general_notes` | `text` | — | Sim | — | — |
| `kitchen_notes` | `text` | — | Sim | — | — |
| `pickup_person_name` | `character varying(255)` | — | Sim | — | — |
| `pickup_person_phone` | `character varying(255)` | — | Sim | — | — |
| `pickup_authorized_by` | `character varying(255)` | — | Sim | — | — |
| `pickup_notes` | `text` | — | Sim | — | — |
| `subtotal_cents` | `integer` | — | Não | `0` | — |
| `adjustments_cents` | `integer` | — | Não | `0` | — |
| `total_cents` | `integer` | — | Não | `0` | — |
| `currency` | `character varying(3)` | — | Não | `'BRL'::character varying` | — |
| `confirmed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `cancelled_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `finished_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `editing_locked_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `editing_locked_reason` | `character varying(255)` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `payment_method` | `character varying(255)` | — | Sim | — | — |
| `payment_status` | `character varying(255)` | — | Não | `'unpaid'::character varying` | — |
| `amount_paid_cents` | `integer` | — | Não | `0` | — |
| `amount_due_cents` | `integer` | — | Não | `0` | — |
| `credit_used_cents` | `integer` | — | Não | `0` | — |
| `credit_generated_cents` | `integer` | — | Não | `0` | — |
| `last_payment_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `payment_confirmed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `delivery_address_id` | `bigint` | FK | Sim | — | `customer_addresses.id` |
| `fulfillment_status` | `character varying(255)` | — | Não | `'pending'::character varying` | — |
| `delivery_status` | `character varying(255)` | — | Sim | — | — |
| `pickup_status` | `character varying(255)` | — | Sim | — | — |
| `delivery_distance_km` | `numeric(8,3)` | — | Sim | — | — |
| `delivery_fee_base_cents` | `integer` | — | Não | `0` | — |
| `delivery_fee_surcharge_percent` | `numeric(5,2)` | — | Não | `'10'::numeric` | — |
| `delivery_fee_surcharge_cents` | `integer` | — | Não | `0` | — |
| `delivery_fee_cents` | `integer` | — | Não | `0` | — |
| `delivery_recipient_name` | `character varying(255)` | — | Sim | — | — |
| `delivery_recipient_phone` | `character varying(255)` | — | Sim | — | — |
| `delivery_reference` | `character varying(255)` | — | Sim | — | — |
| `delivery_notes` | `text` | — | Sim | — | — |
| `delivery_address_snapshot` | `json` | — | Sim | — | — |
| `delivery_calculated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `latest_print_job_id` | `bigint` | FK | Sim | — | `print_jobs.id` |
| `print_required` | `boolean` | — | Não | `true` | — |
| `print_status` | `character varying(255)` | — | Não | `'pending'::character varying` | — |
| `ticket_generated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `printed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `print_waived_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `print_waived_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `print_waiver_reason` | `text` | — | Sim | — | — |
| `print_error_message` | `text` | — | Sim | — | — |
| `customer_name_snapshot` | `character varying(255)` | — | Sim | — | — |
| `customer_phone_snapshot` | `character varying(40)` | — | Sim | — | — |
| `seller_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `seller_name_snapshot` | `character varying(120)` | — | Sim | — | — |

**PK:** id.
- UNIQUE `orders_company_code_unique`: company_id, code.
- UNIQUE `orders_company_date_sequence_unique`: company_id, order_date, daily_sequence.
- INDEX `orders_company_fulfillment_index`: `USING btree (company_id, fulfillment_type, fulfillment_status)`.
- INDEX `orders_company_payment_status_index`: `USING btree (company_id, payment_status)`.
- INDEX `orders_company_print_status_index`: `USING btree (company_id, print_status)`.
- INDEX `orders_company_seller_index`: `USING btree (company_id, seller_user_id)`.
- INDEX `orders_company_status_date_index`: `USING btree (company_id, status, order_date)`.

### `order_items`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.order_items_id_seq'::regclass)` | — |
| `order_id` | `bigint` | FK | Não | — | `orders.id` |
| `product_id` | `bigint` | FK | Sim | — | `products.id` |
| `product_name` | `character varying(255)` | — | Não | — | — |
| `product_type` | `character varying(255)` | — | Sim | — | — |
| `menu_rule_code` | `character varying(255)` | — | Sim | — | — |
| `quantity` | `integer` | — | Não | `1` | — |
| `unit_price_cents` | `integer` | — | Não | `0` | — |
| `options_total_cents` | `integer` | — | Não | `0` | — |
| `total_price_cents` | `integer` | — | Não | `0` | — |
| `currency` | `character varying(3)` | — | Não | `'BRL'::character varying` | — |
| `item_notes` | `text` | — | Sim | — | — |
| `beneficiary_name` | `character varying(255)` | — | Sim | — | — |
| `beneficiary_notes` | `text` | — | Sim | — | — |
| `preferences` | `json` | — | Sim | — | — |
| `restrictions` | `json` | — | Sim | — | — |
| `removed_ingredients` | `json` | — | Sim | — | — |
| `selected_components` | `json` | — | Sim | — | — |
| `substitution_notes` | `text` | — | Sim | — | — |
| `sort_order` | `smallint` | — | Não | `'0'::smallint` | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `weight_grams` | `integer` | — | Sim | — | — |
| `price_per_kg_cents` | `integer` | — | Sim | — | — |

**PK:** id.
- INDEX `order_items_order_sort_index`: `USING btree (order_id, sort_order)`.

### `order_item_options`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.order_item_options_id_seq'::regclass)` | — |
| `order_item_id` | `bigint` | FK | Não | — | `order_items.id` |
| `product_option_id` | `bigint` | FK | Sim | — | `product_options.id` |
| `name` | `character varying(255)` | — | Não | — | — |
| `option_type` | `character varying(255)` | — | Não | `'addon'::character varying` | — |
| `group_code` | `character varying(255)` | — | Sim | — | — |
| `quantity` | `integer` | — | Não | `1` | — |
| `price_delta_cents` | `integer` | — | Não | `0` | — |
| `total_price_cents` | `integer` | — | Não | `0` | — |
| `metadata` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.

### `order_fragments`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.order_fragments_id_seq'::regclass)` | — |
| `order_id` | `bigint` | FK | Não | — | `orders.id` |
| `conversation_id` | `bigint` | FK | Sim | — | `conversations.id` |
| `message_id` | `bigint` | FK | Sim | — | `messages.id` |
| `created_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `source_channel` | `character varying(255)` | — | Não | `'manual'::character varying` | — |
| `fragment_type` | `character varying(255)` | — | Não | `'message'::character varying` | — |
| `content_summary` | `text` | — | Sim | — | — |
| `parsed_payload` | `json` | — | Sim | — | — |
| `is_resolved` | `boolean` | — | Não | `false` | — |
| `resolved_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `order_fragments_order_resolved_index`: `USING btree (order_id, is_resolved)`.

### `order_status_histories`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.order_status_histories_id_seq'::regclass)` | — |
| `order_id` | `bigint` | FK | Não | — | `orders.id` |
| `user_id` | `bigint` | FK | Sim | — | `users.id` |
| `from_status` | `character varying(255)` | — | Sim | — | — |
| `to_status` | `character varying(255)` | — | Não | — | — |
| `reason` | `character varying(255)` | — | Sim | — | — |
| `notes` | `text` | — | Sim | — | — |
| `metadata` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `order_status_histories_order_created_index`: `USING btree (order_id, created_at)`.

## Pagamentos e crédito

### `payments`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.payments_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `order_id` | `bigint` | FK | Não | — | `orders.id` |
| `customer_id` | `bigint` | FK | Sim | — | `customers.id` |
| `created_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `confirmed_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `rejected_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `method` | `character varying(255)` | — | Não | — | — |
| `provider` | `character varying(255)` | — | Não | `'manual'::character varying` | — |
| `status` | `character varying(255)` | — | Não | `'pending'::character varying` | — |
| `amount_cents` | `integer` | — | Não | `0` | — |
| `confirmed_amount_cents` | `integer` | — | Não | `0` | — |
| `amount_due_after_payment_cents` | `integer` | — | Não | `0` | — |
| `currency` | `character varying(3)` | — | Não | `'BRL'::character varying` | — |
| `external_reference` | `character varying(255)` | — | Sim | — | — |
| `overpayment_action` | `character varying(255)` | — | Sim | — | — |
| `paid_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `confirmed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `rejected_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `rejection_reason` | `character varying(255)` | — | Sim | — | — |
| `notes` | `text` | — | Sim | — | — |
| `metadata` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `voided_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `voided_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `void_reason` | `text` | — | Sim | — | — |

**PK:** id.
- INDEX `payments_company_status_index`: `USING btree (company_id, status)`.
- INDEX `payments_customer_status_index`: `USING btree (customer_id, status)`.
- INDEX `payments_order_status_index`: `USING btree (order_id, status)`.

### `payment_proofs`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.payment_proofs_id_seq'::regclass)` | — |
| `payment_id` | `bigint` | FK | Não | — | `payments.id` |
| `order_id` | `bigint` | FK | Não | — | `orders.id` |
| `uploaded_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `source_channel` | `character varying(255)` | — | Não | `'manual'::character varying` | — |
| `storage_disk` | `character varying(255)` | — | Sim | — | — |
| `file_path` | `character varying(255)` | — | Sim | — | — |
| `original_filename` | `character varying(255)` | — | Sim | — | — |
| `mime_type` | `character varying(255)` | — | Sim | — | — |
| `amount_cents` | `integer` | — | Sim | — | — |
| `status` | `character varying(255)` | — | Não | `'received'::character varying` | — |
| `received_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `review_notes` | `text` | — | Sim | — | — |
| `metadata` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `payment_proofs_order_status_index`: `USING btree (order_id, status)`.
- INDEX `payment_proofs_payment_status_index`: `USING btree (payment_id, status)`.

### `customer_credit_movements`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.customer_credit_movements_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `customer_id` | `bigint` | FK | Não | — | `customers.id` |
| `order_id` | `bigint` | FK | Sim | — | `orders.id` |
| `payment_id` | `bigint` | FK | Sim | — | `payments.id` |
| `created_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `type` | `character varying(255)` | — | Não | — | — |
| `direction` | `character varying(255)` | — | Não | — | — |
| `amount_cents` | `integer` | — | Não | — | — |
| `balance_before_cents` | `integer` | — | Não | — | — |
| `balance_after_cents` | `integer` | — | Não | — | — |
| `currency` | `character varying(3)` | — | Não | `'BRL'::character varying` | — |
| `reason` | `character varying(255)` | — | Sim | — | — |
| `notes` | `text` | — | Sim | — | — |
| `metadata` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `credit_movements_company_created_index`: `USING btree (company_id, created_at)`.
- INDEX `credit_movements_customer_created_index`: `USING btree (customer_id, created_at)`.
- INDEX `credit_movements_order_type_index`: `USING btree (order_id, type)`.

## Entregas e endereços

### `delivery_settings`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.delivery_settings_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK / UQ | Não | — | `companies.id` |
| `is_active` | `boolean` | — | Não | `true` | — |
| `calculation_mode` | `character varying(255)` | — | Não | `'manual_distance'::character varying` | — |
| `price_per_km_cents` | `integer` | — | Não | `200` | — |
| `surcharge_percent` | `numeric(5,2)` | — | Não | `'10'::numeric` | — |
| `minimum_fee_cents` | `integer` | — | Sim | — | — |
| `maximum_distance_km` | `numeric(8,3)` | — | Sim | — | — |
| `rounding_mode` | `character varying(255)` | — | Não | `'nearest_cent'::character varying` | — |
| `maps_provider` | `character varying(255)` | — | Não | `'none'::character varying` | — |
| `provider_options` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `delivery_settings_company_id_unique`: company_id.

### `delivery_quotes`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.delivery_quotes_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `order_id` | `bigint` | FK | Não | — | `orders.id` |
| `customer_address_id` | `bigint` | FK | Sim | — | `customer_addresses.id` |
| `delivery_setting_id` | `bigint` | FK | Sim | — | `delivery_settings.id` |
| `quoted_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `fulfillment_type` | `character varying(255)` | — | Não | `'delivery'::character varying` | — |
| `status` | `character varying(255)` | — | Não | `'quoted'::character varying` | — |
| `distance_km` | `numeric(8,3)` | — | Sim | — | — |
| `price_per_km_cents` | `integer` | — | Não | `200` | — |
| `base_fee_cents` | `integer` | — | Não | `0` | — |
| `surcharge_percent` | `numeric(5,2)` | — | Não | `'10'::numeric` | — |
| `surcharge_cents` | `integer` | — | Não | `0` | — |
| `delivery_fee_cents` | `integer` | — | Não | `0` | — |
| `currency` | `character varying(3)` | — | Não | `'BRL'::character varying` | — |
| `calculation_mode` | `character varying(255)` | — | Não | `'manual_distance'::character varying` | — |
| `maps_provider` | `character varying(255)` | — | Não | `'none'::character varying` | — |
| `external_route_id` | `character varying(255)` | — | Sim | — | — |
| `delivery_address_snapshot` | `json` | — | Sim | — | — |
| `recipient_name` | `character varying(255)` | — | Sim | — | — |
| `recipient_phone` | `character varying(255)` | — | Sim | — | — |
| `address_reference` | `character varying(255)` | — | Sim | — | — |
| `delivery_notes` | `text` | — | Sim | — | — |
| `maps_metadata` | `json` | — | Sim | — | — |
| `quoted_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `accepted_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `delivery_quotes_company_status_index`: `USING btree (company_id, status)`.
- INDEX `delivery_quotes_order_status_index`: `USING btree (order_id, status)`.

## Comandas e impressão

### `printer_settings`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.printer_settings_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `name` | `character varying(255)` | — | Não | — | — |
| `printer_model` | `character varying(255)` | — | Sim | — | — |
| `print_mode` | `character varying(255)` | — | Não | `'browser_html'::character varying` | — |
| `connection_type` | `character varying(255)` | — | Não | `'browser_driver'::character varying` | — |
| `status` | `character varying(255)` | — | Não | `'active'::character varying` | — |
| `paper_width_mm` | `smallint` | — | Não | `'80'::smallint` | — |
| `is_default` | `boolean` | — | Não | `false` | — |
| `settings` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `printer_settings_company_status_index`: `USING btree (company_id, status)`.

### `receipt_templates`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.receipt_templates_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `code` | `character varying(255)` | — | Não | — | — |
| `name` | `character varying(255)` | — | Não | — | — |
| `template_type` | `character varying(255)` | — | Não | `'order_ticket'::character varying` | — |
| `target_audience` | `character varying(255)` | — | Não | `'kitchen'::character varying` | — |
| `view_name` | `character varying(255)` | — | Não | `'printing.order-ticket'::character varying` | — |
| `width_chars` | `smallint` | — | Não | `'32'::smallint` | — |
| `includes_financials` | `boolean` | — | Não | `true` | — |
| `is_default` | `boolean` | — | Não | `false` | — |
| `settings` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- UNIQUE `receipt_templates_company_code_unique`: company_id, code.
- INDEX `receipt_templates_company_type_target_index`: `USING btree (company_id, template_type, target_audience)`.

### `print_jobs`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.print_jobs_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `order_id` | `bigint` | FK | Não | — | `orders.id` |
| `receipt_template_id` | `bigint` | FK | Sim | — | `receipt_templates.id` |
| `printer_setting_id` | `bigint` | FK | Sim | — | `printer_settings.id` |
| `requested_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `printed_by_user_id` | `bigint` | FK | Sim | — | `users.id` |
| `parent_print_job_id` | `bigint` | FK | Sim | — | `print_jobs.id` |
| `job_type` | `character varying(255)` | — | Não | `'order_ticket'::character varying` | — |
| `target_audience` | `character varying(255)` | — | Não | `'kitchen'::character varying` | — |
| `status` | `character varying(255)` | — | Não | `'previewed'::character varying` | — |
| `copy_number` | `smallint` | — | Não | `'1'::smallint` | — |
| `is_reprint` | `boolean` | — | Não | `false` | — |
| `preview_url` | `character varying(255)` | — | Sim | — | — |
| `html_content` | `text` | — | Sim | — | — |
| `text_content` | `text` | — | Sim | — | — |
| `rendered_payload` | `json` | — | Sim | — | — |
| `error_message` | `text` | — | Sim | — | — |
| `requested_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `previewed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `printing_started_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `printed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `failed_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `print_jobs_company_status_index`: `USING btree (company_id, status)`.
- INDEX `print_jobs_order_status_index`: `USING btree (order_id, status)`.

### `print_job_events`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.print_job_events_id_seq'::regclass)` | — |
| `company_id` | `bigint` | FK | Não | — | `companies.id` |
| `order_id` | `bigint` | FK | Não | — | `orders.id` |
| `print_job_id` | `bigint` | FK | Sim | — | `print_jobs.id` |
| `user_id` | `bigint` | FK | Sim | — | `users.id` |
| `event_type` | `character varying(255)` | — | Não | — | — |
| `from_status` | `character varying(255)` | — | Sim | — | — |
| `to_status` | `character varying(255)` | — | Sim | — | — |
| `message` | `text` | — | Sim | — | — |
| `metadata` | `json` | — | Sim | — | — |
| `created_at` | `timestamp(0) without time zone` | — | Sim | — | — |
| `updated_at` | `timestamp(0) without time zone` | — | Sim | — | — |

**PK:** id.
- INDEX `print_job_events_company_event_index`: `USING btree (company_id, event_type)`.
- INDEX `print_job_events_order_event_index`: `USING btree (order_id, event_type)`.

## Infraestrutura do Laravel

### `cache`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `key` | `character varying(255)` | PK | Não | — | — |
| `value` | `text` | — | Não | — | — |
| `expiration` | `bigint` | — | Não | — | — |

**PK:** key.
- INDEX `cache_expiration_index`: `USING btree (expiration)`.

### `cache_locks`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `key` | `character varying(255)` | PK | Não | — | — |
| `owner` | `character varying(255)` | — | Não | — | — |
| `expiration` | `bigint` | — | Não | — | — |

**PK:** key.
- INDEX `cache_locks_expiration_index`: `USING btree (expiration)`.

### `failed_jobs`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.failed_jobs_id_seq'::regclass)` | — |
| `uuid` | `character varying(255)` | UQ | Não | — | — |
| `connection` | `character varying(255)` | — | Não | — | — |
| `queue` | `character varying(255)` | — | Não | — | — |
| `payload` | `text` | — | Não | — | — |
| `exception` | `text` | — | Não | — | — |
| `failed_at` | `timestamp(0) without time zone` | — | Não | `CURRENT_TIMESTAMP` | — |

**PK:** id.
- UNIQUE `failed_jobs_uuid_unique`: uuid.
- INDEX `failed_jobs_connection_queue_failed_at_index`: `USING btree (connection, queue, failed_at)`.

### `job_batches`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `character varying(255)` | PK | Não | — | — |
| `name` | `character varying(255)` | — | Não | — | — |
| `total_jobs` | `integer` | — | Não | — | — |
| `pending_jobs` | `integer` | — | Não | — | — |
| `failed_jobs` | `integer` | — | Não | — | — |
| `failed_job_ids` | `text` | — | Não | — | — |
| `options` | `text` | — | Sim | — | — |
| `cancelled_at` | `integer` | — | Sim | — | — |
| `created_at` | `integer` | — | Não | — | — |
| `finished_at` | `integer` | — | Sim | — | — |

**PK:** id.

### `jobs`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `bigint` | PK | Não | `nextval('public.jobs_id_seq'::regclass)` | — |
| `queue` | `character varying(255)` | — | Não | — | — |
| `payload` | `text` | — | Não | — | — |
| `attempts` | `smallint` | — | Não | — | — |
| `reserved_at` | `integer` | — | Sim | — | — |
| `available_at` | `integer` | — | Não | — | — |
| `created_at` | `integer` | — | Não | — | — |

**PK:** id.
- INDEX `jobs_queue_index`: `USING btree (queue)`.

### `migrations`

| Coluna | Tipo PostgreSQL | Chaves | NULL permitido | Default | Referência |
|---|---|---|---|---|---|
| `id` | `integer` | PK | Não | `nextval('public.migrations_id_seq'::regclass)` | — |
| `migration` | `character varying(255)` | — | Não | — | — |
| `batch` | `integer` | — | Não | — | — |

**PK:** id.
