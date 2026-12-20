# I Love Purchasing for Dolibarr ERP/CRM (`ilovepurchasing`)

Free, open-source GNU GPL v3+ Dolibarr external module connecting **Dolibarr ERP/CRM (v16–v20+)** to **I Love Purchasing** ([ilovepurchasing.com/purchasing/dolibarr](https://ilovepurchasing.com/purchasing/dolibarr)) — operated by **Lancaster Agentic LLC**.

> *Independent third-party integration by I Love Purchasing (Lancaster Agentic LLC) — not affiliated with or endorsed by Dolibarr Association.*

## What It Does

I Love Purchasing connects to your Dolibarr REST API (using your own Dolibarr user API key) to compute deterministic demand forecasts, safety stock, supplier lead times, stockout alerts, and editable buy lists — available both in our browser purchasing workspace and via remote Streamable HTTP MCP (`https://api.ilovepurchasing.com/mcp`) in ChatGPT, Claude, Microsoft Copilot, or Cursor.

- **Native Dolibarr Supplier Orders:** Review suggested reorder quantities by supplier and create draft supplier orders directly inside Dolibarr on explicit approval.
- **Per-Person Permissions:** Workspace admins assign `Off`, `Read-Only`, or `Read & Write` access per teammate.
- **Safety Boundaries:** Never pays invoices, moves money, emails suppliers, or transmits orders to vendors.
- **Pricing:** Free for businesses with `$5M` or less in annual purchase orders (`$0`, unlimited teammates).

## Installation (DoliStore Package or Manual)

1. Download `module_ilovepurchasing-1.0.0.zip` from [GitHub Releases](https://github.com/LancasterAgentic/ilovepurchasing-dolibarr/releases) (or DoliStore).
2. In Dolibarr, go to **Home -> Setup -> Modules/Applications -> Deploy/install external app/module** and upload `module_ilovepurchasing-1.0.0.zip`.
3. Enable **I Love Purchasing** and open its Setup page to link your Dolibarr REST API key at [app.ilovepurchasing.com/connect?system=dolibarr](https://app.ilovepurchasing.com/connect?system=dolibarr).

## Documentation & Support

- **Dolibarr Integration Page:** [https://ilovepurchasing.com/purchasing/dolibarr](https://ilovepurchasing.com/purchasing/dolibarr)
- **Step-by-Step Purchasing Guide:** [https://ilovepurchasing.com/how-to-run-purchasing-in-dolibarr](https://ilovepurchasing.com/how-to-run-purchasing-in-dolibarr)
- **Support:** [support@ilovepurchasing.com](mailto:support@ilovepurchasing.com)
- **Privacy Policy:** [https://ilovepurchasing.com/privacy](https://ilovepurchasing.com/privacy)
