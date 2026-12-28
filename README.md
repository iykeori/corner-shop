# Corner Shop

A small practice shop to deploy on AWS. It's written in Laravel and keeps its products, baskets and orders in MySQL. Nothing is sold: there are no payments, accounts or emails.

Use it if you're following one of my cloud projects and have no Laravel app of your own. You don't have to: another PHP/Laravel app can take its place.

![The home page of Corner Shop](screenshot.png)

## What's in here

| Name | What it is |
|---|---|
| `shop/` | The app, with everything it needs. You don't have to install PHP |
| `V1__corner-shop.sql` | The tables and the 12 products. Flyway loads it once |
| `pack.sh` | Makes `corner-shop.zip`, the file your deployment downloads |

## Use it

1. Download it and pack it. `corner-shop.zip` isn't in this repo, because every copy needs its own secret key. `pack.sh` makes the zip for you, with a new key inside:

   ```bash
   git clone https://github.com/iykeori/corner-shop.git
   cd corner-shop
   ./pack.sh
   ```

2. Put `corner-shop.zip` where your project expects it: in a private GitHub repo with Git LFS (Kubernetes, ECS, CI/CD), or in the S3 bucket (EC2).
3. Upload `V1__corner-shop.sql` to the S3 bucket.
4. Tell the project the new names. My projects look for `nest.zip` and `V1__nest.sql` until you do:

   | Project | Zip name, without `.zip` | Address of the SQL file |
   |---|---|---|
   | EC2 | `application_code_file_name` and `web_files_s3_uri` in `terraform.tfvars` | `sql_script_s3_uri` in `terraform.tfvars` |
   | Kubernetes | `APPLICATION_CODE_FILE_NAME` in `docker/build-push-image.sh` | `sql_script_s3_uri` in `infra/main.tf` |
   | ECS | `APPLICATION_CODE_FILE_NAME` in `docker/build-push-image.sh` | `sql_script_s3_uri` in `main.tf` |
   | CI/CD | `APPLICATION_CODE_FILE_NAME` in `.github/workflows/nest-app.yml` | `sql_script_s3_uri` in `terraform-modules/nest-app/main.tf` |

   The guides on my website have commands that do this for you.

## See if it works

- The home page shows 12 products.
- **Which server am I on?** at the bottom shows which copy answered, and whether the connection to the database is encrypted. With two copies running, reload it and the first line changes.
- "The shelves are empty" means that the SQL file hasn't been loaded yet.
- `/.env` must answer 404.

## Good to know

- Tested in local containers with PHP 8.3 to 8.6 and MySQL 8.4 and 9.7.
- It needs PHP 8.3 or newer and MySQL 8.4 or newer.
- For a database that accepts only encrypted connections, `MYSQL_ATTR_SSL_CA` must point to Amazon's certificate file. The Dockerfiles in the projects do this for you.
- Run it only behind a load balancer. It trusts what the load balancer says about the visitor.
- Keep the zip private once you've packed it, because it has your key in it.
