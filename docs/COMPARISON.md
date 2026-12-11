# Comparison of the three builds

| Topic | Plain PHP | CodeIgniter 4 (MVC) | REST API with jQuery client |
|---|---|---|---|
| URLs | One file per page (`article.php?slug=`) | Routes to controllers (`/article/{slug}`) | Resources under `/api/v1` |
| Code layout | Logic, SQL and HTML close together in each page | Models, views and controllers are separate | Same models, controllers return JSON |
| Database | PDO with prepared statements | Query Builder and models | Same as MVC |
| Shared layout | `include` header and footer | Layouts, sections and view components | The browser builds the page with jQuery |
| Login | PHP sessions | Sessions and route filters | Bearer token in a header, no session |
| CSRF | Own token functions | Built-in CSRF filter | Not needed: no cookie is used to authorise |
| Page updates | Full reload | Full reload | Only the changed part reloads |
| Roles | Admin and reader | Reader, reporter, editor, admin | Same rules as MVC |

**What the framework gave:** routing, validation, CSRF, filters and escaping helpers that we wrote by hand, or did not have, in plain PHP. The cost is more files and a learning curve, and `vendor/` must be installed with Composer.

**What the API gave:** any client can use the same data and rules. The cost is a second way in that needs its own authentication, error format and tests, and the client must handle loading, empty and error states itself.

**When to use which:** plain PHP suits a very small site. MVC suits a site that grows and has several people and roles. An API is worth it when more than one client needs the data.
