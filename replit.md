# Workspace

## Overview

pnpm workspace monorepo using TypeScript. Each package manages its own dependencies.

An uploaded Laravel project is available in `shop_alip`. It is a role-based login application for Shop Alip with `admin`, `kasir`, and `user` dashboards, backed by a local MySQL-compatible MariaDB service.

## Stack

- **Monorepo tool**: pnpm workspaces
- **Node.js version**: 24
- **Package manager**: pnpm
- **TypeScript version**: 5.9
- **API framework**: Express 5
- **Database**: PostgreSQL + Drizzle ORM
- **Validation**: Zod (`zod/v4`), `drizzle-zod`
- **API codegen**: Orval (from OpenAPI spec)
- **Build**: esbuild (CJS bundle)
- **Laravel app**: Laravel 12 in `shop_alip`
- **Laravel database**: MySQL-compatible MariaDB on `127.0.0.1:3307`

## Key Commands

- `pnpm run typecheck` — full typecheck across all packages
- `pnpm run build` — typecheck + build all packages
- `pnpm --filter @workspace/api-spec run codegen` — regenerate API hooks and Zod schemas from OpenAPI spec
- `pnpm --filter @workspace/db run push` — push DB schema changes (dev only)
- `pnpm --filter @workspace/api-server run dev` — run API server locally
- `bash shop_alip/scripts/start-laravel.sh` — start MariaDB, migrate/seed, and serve the Laravel app

See the `pnpm-workspace` skill for workspace structure, TypeScript setup, and package details.
