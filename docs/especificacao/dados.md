# Estrutura física e vínculos

Em 12/12/2026, extraímos os metadados do esquema público do PostgreSQL acadêmico. O inventário descreve as 66 tabelas e as 160 chaves estrangeiras. Os [diagramas e o dicionário](../diagramas/banco-de-dados/README.md) detalham as colunas por domínio.

A nulabilidade se refere à coluna de origem. A regra de exclusão indica o comportamento do banco quando o registro referenciado é removido. As regras da aplicação podem impedir a exclusão antes dessa etapa.

## Tabelas

| Tabela | Colunas | Colunas que referenciam outras linhas |
|---|---:|---|
| `ai_automation_settings` | 13 | `company_id` |
| `ai_response_suggestions` | 22 | `company_id`, `conversation_id`, `message_id`, `requested_by_user_id`, `reviewed_by_user_id` |
| `automation_events` | 18 | `ai_response_suggestion_id`, `company_id`, `conversation_id`, `created_by_user_id`, `message_id`, `order_id` |
| `cache` | 3 | — |
| `cache_locks` | 3 | — |
| `combo_items` | 11 | `combo_product_id`, `company_id`, `included_product_id` |
| `companies` | 5 | — |
| `company_settings` | 11 | `company_id` |
| `conversation_alerts` | 21 | `acknowledged_by_user_id`, `assigned_user_id`, `company_id`, `conversation_id`, `message_id`, `order_id`, `payment_id`, `payment_proof_id`, `resolved_by_user_id` |
| `conversation_quick_replies` | 12 | `company_id`, `created_by`, `updated_by` |
| `conversations` | 31 | `active_order_id`, `assigned_user_id`, `company_id`, `customer_id`, `manual_takeover_by_user_id`, `pinned_by_user_id` |
| `customer_addresses` | 21 | `company_id`, `customer_id` |
| `customer_credit_movements` | 17 | `company_id`, `created_by_user_id`, `customer_id`, `order_id`, `payment_id` |
| `customers` | 14 | `company_id` |
| `daily_component_availability` | 10 | `company_id`, `marked_by_user_id`, `menu_component_id`, `replacement_component_id` |
| `daily_menu_component_adjustments` | 11 | `company_id`, `marked_by_user_id`, `menu_component_id` |
| `daily_menu_option_overrides` | 9 | `company_id`, `marked_by_user_id`, `product_option_id` |
| `daily_menu_overrides` | 10 | `company_id`, `marked_by_user_id`, `product_id`, `replacement_product_id` |
| `daily_product_component_overrides` | 10 | `company_id`, `marked_by_user_id`, `menu_component_id`, `product_id` |
| `delivery_quotes` | 28 | `company_id`, `customer_address_id`, `delivery_setting_id`, `order_id`, `quoted_by_user_id` |
| `delivery_settings` | 13 | `company_id` |
| `failed_jobs` | 7 | — |
| `job_batches` | 10 | — |
| `jobs` | 7 | — |
| `menu_components` | 11 | `company_id` |
| `messages` | 26 | `conversation_id`, `hidden_by_user_id`, `pinned_by_user_id`, `reply_to_message_id` |
| `migrations` | 3 | — |
| `operating_hour_exceptions` | 9 | `company_id` |
| `operating_hours` | 9 | `company_id` |
| `order_fragments` | 13 | `conversation_id`, `created_by_user_id`, `message_id`, `order_id` |
| `order_item_options` | 12 | `order_item_id`, `product_option_id` |
| `order_items` | 24 | `order_id`, `product_id` |
| `order_status_histories` | 10 | `order_id`, `user_id` |
| `orders` | 73 | `company_id`, `conversation_id`, `created_by_user_id`, `delivery_address_id`, `latest_print_job_id`, `payer_customer_id`, `print_waived_by_user_id`, `recurring_order_reference_id`, `seller_user_id` |
| `passkeys` | 8 | `user_id` |
| `password_reset_tokens` | 3 | — |
| `payment_proofs` | 16 | `order_id`, `payment_id`, `uploaded_by_user_id` |
| `payments` | 27 | `company_id`, `confirmed_by_user_id`, `created_by_user_id`, `customer_id`, `order_id`, `rejected_by_user_id`, `voided_by_user_id` |
| `permission_role` | 4 | `permission_id`, `role_id` |
| `permission_user` | 5 | `permission_id`, `user_id` |
| `permissions` | 5 | — |
| `print_job_events` | 12 | `company_id`, `order_id`, `print_job_id`, `user_id` |
| `print_jobs` | 25 | `company_id`, `order_id`, `parent_print_job_id`, `printed_by_user_id`, `printer_setting_id`, `receipt_template_id`, `requested_by_user_id` |
| `printer_settings` | 12 | `company_id` |
| `product_categories` | 10 | `company_id` |
| `product_group_components` | 12 | `menu_component_id`, `product_option_group_id` |
| `product_group_products` | 12 | `product_option_group_id`, `selectable_product_id` |
| `product_option_groups` | 17 | `company_id`, `product_id` |
| `product_options` | 15 | `company_id`, `product_id` |
| `product_service_days` | 7 | `company_id`, `product_id` |
| `products` | 19 | `category_id`, `company_id` |
| `receipt_templates` | 13 | `company_id` |
| `restaurant_profiles` | 21 | `company_id` |
| `role_user` | 4 | `role_id`, `user_id` |
| `roles` | 5 | — |
| `sessions` | 6 | — |
| `support_tickets` | 17 | `company_id`, `related_customer_id`, `related_order_id`, `user_id` |
| `users` | 17 | `company_id` |
| `weekly_menu_component_items` | 11 | `company_id`, `menu_component_id`, `weekly_menu_id` |
| `weekly_menu_items` | 9 | `product_id`, `weekly_menu_id` |
| `weekly_menus` | 9 | `company_id` |
| `whatsapp_accounts` | 16 | `company_id` |
| `whatsapp_media_files` | 20 | `company_id`, `message_id`, `whatsapp_account_id`, `whatsapp_webhook_event_id` |
| `whatsapp_message_deliveries` | 21 | `company_id`, `conversation_id`, `message_id`, `whatsapp_account_id` |
| `whatsapp_sticker_favorites` | 6 | `company_id`, `whatsapp_media_file_id` |
| `whatsapp_webhook_events` | 18 | `company_id`, `whatsapp_account_id` |

## Restrições referenciais

| Origem | Destino | Aceita nulo | Ao excluir o destino |
|---|---|---|---|
| `ai_automation_settings.company_id` | `companies.id` | Não | `CASCADE` |
| `ai_response_suggestions.company_id` | `companies.id` | Não | `CASCADE` |
| `ai_response_suggestions.conversation_id` | `conversations.id` | Não | `CASCADE` |
| `ai_response_suggestions.message_id` | `messages.id` | Sim | `SET NULL` |
| `ai_response_suggestions.requested_by_user_id` | `users.id` | Sim | `SET NULL` |
| `ai_response_suggestions.reviewed_by_user_id` | `users.id` | Sim | `SET NULL` |
| `automation_events.ai_response_suggestion_id` | `ai_response_suggestions.id` | Sim | `SET NULL` |
| `automation_events.company_id` | `companies.id` | Não | `CASCADE` |
| `automation_events.conversation_id` | `conversations.id` | Sim | `SET NULL` |
| `automation_events.created_by_user_id` | `users.id` | Sim | `SET NULL` |
| `automation_events.message_id` | `messages.id` | Sim | `SET NULL` |
| `automation_events.order_id` | `orders.id` | Sim | `SET NULL` |
| `combo_items.combo_product_id` | `products.id` | Não | `CASCADE` |
| `combo_items.company_id` | `companies.id` | Não | `CASCADE` |
| `combo_items.included_product_id` | `products.id` | Não | `CASCADE` |
| `company_settings.company_id` | `companies.id` | Não | `CASCADE` |
| `conversation_alerts.acknowledged_by_user_id` | `users.id` | Sim | `SET NULL` |
| `conversation_alerts.assigned_user_id` | `users.id` | Sim | `SET NULL` |
| `conversation_alerts.company_id` | `companies.id` | Não | `CASCADE` |
| `conversation_alerts.conversation_id` | `conversations.id` | Sim | `CASCADE` |
| `conversation_alerts.message_id` | `messages.id` | Sim | `SET NULL` |
| `conversation_alerts.order_id` | `orders.id` | Sim | `SET NULL` |
| `conversation_alerts.payment_id` | `payments.id` | Sim | `SET NULL` |
| `conversation_alerts.payment_proof_id` | `payment_proofs.id` | Sim | `SET NULL` |
| `conversation_alerts.resolved_by_user_id` | `users.id` | Sim | `SET NULL` |
| `conversation_quick_replies.company_id` | `companies.id` | Não | `CASCADE` |
| `conversation_quick_replies.created_by` | `users.id` | Sim | `SET NULL` |
| `conversation_quick_replies.updated_by` | `users.id` | Sim | `SET NULL` |
| `conversations.active_order_id` | `orders.id` | Sim | `SET NULL` |
| `conversations.assigned_user_id` | `users.id` | Sim | `SET NULL` |
| `conversations.company_id` | `companies.id` | Não | `CASCADE` |
| `conversations.customer_id` | `customers.id` | Não | `CASCADE` |
| `conversations.manual_takeover_by_user_id` | `users.id` | Sim | `SET NULL` |
| `conversations.pinned_by_user_id` | `users.id` | Sim | `SET NULL` |
| `customer_addresses.company_id` | `companies.id` | Não | `CASCADE` |
| `customer_addresses.customer_id` | `customers.id` | Sim | `SET NULL` |
| `customer_credit_movements.company_id` | `companies.id` | Não | `CASCADE` |
| `customer_credit_movements.created_by_user_id` | `users.id` | Sim | `SET NULL` |
| `customer_credit_movements.customer_id` | `customers.id` | Não | `CASCADE` |
| `customer_credit_movements.order_id` | `orders.id` | Sim | `SET NULL` |
| `customer_credit_movements.payment_id` | `payments.id` | Sim | `SET NULL` |
| `customers.company_id` | `companies.id` | Não | `CASCADE` |
| `daily_component_availability.company_id` | `companies.id` | Não | `CASCADE` |
| `daily_component_availability.marked_by_user_id` | `users.id` | Sim | `SET NULL` |
| `daily_component_availability.menu_component_id` | `menu_components.id` | Não | `CASCADE` |
| `daily_component_availability.replacement_component_id` | `menu_components.id` | Sim | `SET NULL` |
| `daily_menu_component_adjustments.company_id` | `companies.id` | Não | `CASCADE` |
| `daily_menu_component_adjustments.marked_by_user_id` | `users.id` | Sim | `SET NULL` |
| `daily_menu_component_adjustments.menu_component_id` | `menu_components.id` | Não | `CASCADE` |
| `daily_menu_option_overrides.company_id` | `companies.id` | Não | `CASCADE` |
| `daily_menu_option_overrides.marked_by_user_id` | `users.id` | Sim | `SET NULL` |
| `daily_menu_option_overrides.product_option_id` | `product_options.id` | Não | `CASCADE` |
| `daily_menu_overrides.company_id` | `companies.id` | Não | `CASCADE` |
| `daily_menu_overrides.marked_by_user_id` | `users.id` | Sim | `SET NULL` |
| `daily_menu_overrides.product_id` | `products.id` | Não | `CASCADE` |
| `daily_menu_overrides.replacement_product_id` | `products.id` | Sim | `SET NULL` |
| `daily_product_component_overrides.company_id` | `companies.id` | Não | `CASCADE` |
| `daily_product_component_overrides.marked_by_user_id` | `users.id` | Sim | `SET NULL` |
| `daily_product_component_overrides.menu_component_id` | `menu_components.id` | Não | `CASCADE` |
| `daily_product_component_overrides.product_id` | `products.id` | Não | `CASCADE` |
| `delivery_quotes.company_id` | `companies.id` | Não | `CASCADE` |
| `delivery_quotes.customer_address_id` | `customer_addresses.id` | Sim | `SET NULL` |
| `delivery_quotes.delivery_setting_id` | `delivery_settings.id` | Sim | `SET NULL` |
| `delivery_quotes.order_id` | `orders.id` | Não | `CASCADE` |
| `delivery_quotes.quoted_by_user_id` | `users.id` | Sim | `SET NULL` |
| `delivery_settings.company_id` | `companies.id` | Não | `CASCADE` |
| `menu_components.company_id` | `companies.id` | Não | `CASCADE` |
| `messages.conversation_id` | `conversations.id` | Não | `CASCADE` |
| `messages.hidden_by_user_id` | `users.id` | Sim | `SET NULL` |
| `messages.pinned_by_user_id` | `users.id` | Sim | `SET NULL` |
| `messages.reply_to_message_id` | `messages.id` | Sim | `SET NULL` |
| `operating_hour_exceptions.company_id` | `companies.id` | Não | `CASCADE` |
| `operating_hours.company_id` | `companies.id` | Não | `CASCADE` |
| `order_fragments.conversation_id` | `conversations.id` | Sim | `SET NULL` |
| `order_fragments.created_by_user_id` | `users.id` | Sim | `SET NULL` |
| `order_fragments.message_id` | `messages.id` | Sim | `SET NULL` |
| `order_fragments.order_id` | `orders.id` | Não | `CASCADE` |
| `order_item_options.order_item_id` | `order_items.id` | Não | `CASCADE` |
| `order_item_options.product_option_id` | `product_options.id` | Sim | `SET NULL` |
| `order_items.order_id` | `orders.id` | Não | `CASCADE` |
| `order_items.product_id` | `products.id` | Sim | `SET NULL` |
| `order_status_histories.order_id` | `orders.id` | Não | `CASCADE` |
| `order_status_histories.user_id` | `users.id` | Sim | `SET NULL` |
| `orders.company_id` | `companies.id` | Não | `CASCADE` |
| `orders.conversation_id` | `conversations.id` | Sim | `SET NULL` |
| `orders.created_by_user_id` | `users.id` | Sim | `SET NULL` |
| `orders.delivery_address_id` | `customer_addresses.id` | Sim | `SET NULL` |
| `orders.latest_print_job_id` | `print_jobs.id` | Sim | `SET NULL` |
| `orders.payer_customer_id` | `customers.id` | Sim | `SET NULL` |
| `orders.print_waived_by_user_id` | `users.id` | Sim | `SET NULL` |
| `orders.recurring_order_reference_id` | `orders.id` | Sim | `SET NULL` |
| `orders.seller_user_id` | `users.id` | Sim | `SET NULL` |
| `passkeys.user_id` | `users.id` | Não | `CASCADE` |
| `payment_proofs.order_id` | `orders.id` | Não | `CASCADE` |
| `payment_proofs.payment_id` | `payments.id` | Não | `CASCADE` |
| `payment_proofs.uploaded_by_user_id` | `users.id` | Sim | `SET NULL` |
| `payments.company_id` | `companies.id` | Não | `CASCADE` |
| `payments.confirmed_by_user_id` | `users.id` | Sim | `SET NULL` |
| `payments.created_by_user_id` | `users.id` | Sim | `SET NULL` |
| `payments.customer_id` | `customers.id` | Sim | `SET NULL` |
| `payments.order_id` | `orders.id` | Não | `CASCADE` |
| `payments.rejected_by_user_id` | `users.id` | Sim | `SET NULL` |
| `payments.voided_by_user_id` | `users.id` | Sim | `SET NULL` |
| `permission_role.permission_id` | `permissions.id` | Não | `CASCADE` |
| `permission_role.role_id` | `roles.id` | Não | `CASCADE` |
| `permission_user.permission_id` | `permissions.id` | Não | `CASCADE` |
| `permission_user.user_id` | `users.id` | Não | `CASCADE` |
| `print_job_events.company_id` | `companies.id` | Não | `CASCADE` |
| `print_job_events.order_id` | `orders.id` | Não | `CASCADE` |
| `print_job_events.print_job_id` | `print_jobs.id` | Sim | `SET NULL` |
| `print_job_events.user_id` | `users.id` | Sim | `SET NULL` |
| `print_jobs.company_id` | `companies.id` | Não | `CASCADE` |
| `print_jobs.order_id` | `orders.id` | Não | `CASCADE` |
| `print_jobs.parent_print_job_id` | `print_jobs.id` | Sim | `SET NULL` |
| `print_jobs.printed_by_user_id` | `users.id` | Sim | `SET NULL` |
| `print_jobs.printer_setting_id` | `printer_settings.id` | Sim | `SET NULL` |
| `print_jobs.receipt_template_id` | `receipt_templates.id` | Sim | `SET NULL` |
| `print_jobs.requested_by_user_id` | `users.id` | Sim | `SET NULL` |
| `printer_settings.company_id` | `companies.id` | Não | `CASCADE` |
| `product_categories.company_id` | `companies.id` | Não | `CASCADE` |
| `product_group_components.menu_component_id` | `menu_components.id` | Não | `CASCADE` |
| `product_group_components.product_option_group_id` | `product_option_groups.id` | Não | `CASCADE` |
| `product_group_products.product_option_group_id` | `product_option_groups.id` | Não | `CASCADE` |
| `product_group_products.selectable_product_id` | `products.id` | Não | `CASCADE` |
| `product_option_groups.company_id` | `companies.id` | Não | `CASCADE` |
| `product_option_groups.product_id` | `products.id` | Não | `CASCADE` |
| `product_options.company_id` | `companies.id` | Não | `CASCADE` |
| `product_options.product_id` | `products.id` | Sim | `CASCADE` |
| `product_service_days.company_id` | `companies.id` | Não | `CASCADE` |
| `product_service_days.product_id` | `products.id` | Não | `CASCADE` |
| `products.category_id` | `product_categories.id` | Não | `CASCADE` |
| `products.company_id` | `companies.id` | Não | `CASCADE` |
| `receipt_templates.company_id` | `companies.id` | Não | `CASCADE` |
| `restaurant_profiles.company_id` | `companies.id` | Não | `CASCADE` |
| `role_user.role_id` | `roles.id` | Não | `CASCADE` |
| `role_user.user_id` | `users.id` | Não | `CASCADE` |
| `support_tickets.company_id` | `companies.id` | Não | `CASCADE` |
| `support_tickets.related_customer_id` | `customers.id` | Sim | `SET NULL` |
| `support_tickets.related_order_id` | `orders.id` | Sim | `SET NULL` |
| `support_tickets.user_id` | `users.id` | Não | `CASCADE` |
| `users.company_id` | `companies.id` | Sim | `SET NULL` |
| `weekly_menu_component_items.company_id` | `companies.id` | Não | `CASCADE` |
| `weekly_menu_component_items.menu_component_id` | `menu_components.id` | Não | `CASCADE` |
| `weekly_menu_component_items.weekly_menu_id` | `weekly_menus.id` | Não | `CASCADE` |
| `weekly_menu_items.product_id` | `products.id` | Não | `CASCADE` |
| `weekly_menu_items.weekly_menu_id` | `weekly_menus.id` | Não | `CASCADE` |
| `weekly_menus.company_id` | `companies.id` | Não | `CASCADE` |
| `whatsapp_accounts.company_id` | `companies.id` | Não | `CASCADE` |
| `whatsapp_media_files.company_id` | `companies.id` | Não | `CASCADE` |
| `whatsapp_media_files.message_id` | `messages.id` | Sim | `SET NULL` |
| `whatsapp_media_files.whatsapp_account_id` | `whatsapp_accounts.id` | Sim | `SET NULL` |
| `whatsapp_media_files.whatsapp_webhook_event_id` | `whatsapp_webhook_events.id` | Sim | `SET NULL` |
| `whatsapp_message_deliveries.company_id` | `companies.id` | Não | `CASCADE` |
| `whatsapp_message_deliveries.conversation_id` | `conversations.id` | Sim | `SET NULL` |
| `whatsapp_message_deliveries.message_id` | `messages.id` | Sim | `SET NULL` |
| `whatsapp_message_deliveries.whatsapp_account_id` | `whatsapp_accounts.id` | Sim | `SET NULL` |
| `whatsapp_sticker_favorites.company_id` | `companies.id` | Não | `CASCADE` |
| `whatsapp_sticker_favorites.whatsapp_media_file_id` | `whatsapp_media_files.id` | Sim | `SET NULL` |
| `whatsapp_webhook_events.company_id` | `companies.id` | Sim | `SET NULL` |
| `whatsapp_webhook_events.whatsapp_account_id` | `whatsapp_accounts.id` | Sim | `SET NULL` |
