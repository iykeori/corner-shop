# Corner Shop

A small practice shop to deploy on AWS. It's written in Laravel and keeps its products, baskets and orders in MySQL. Nothing is sold: there are no payments, accounts or emails.

Use it if you're following one of my cloud projects and have no Laravel app of your own. You don't have to: another PHP/Laravel app can take its place.

![The home page of Corner Shop](screenshot.png)

## What's in here

| Name | What it is |
|---|---|
| `nest/` | The app, with everything it needs. You don't have to install PHP |
| `V1__nest.sql` | The tables and the 12 products. Flyway loads it once |
| `pack.sh` | Makes `nest.zip`, the file your deployment downloads |

The names say "nest" because that's what the projects look for.

## Use it

1. Download it and pack it. This makes `nest.zip` with a new secret key inside:

   ```bash
   git clone https://github.com/iykeori/corner-shop.git
   cd corner-shop
   ./pack.sh
   ```

2. Put `nest.zip` where your project expects it: in a private GitHub repo with Git LFS (Kubernetes, ECS, CI/CD), or in the S3 bucket (EC2).
3. Upload `V1__nest.sql` to the S3 bucket.

Already have a `nest.zip` that you want to keep? Run `./pack.sh cornershop` to get `cornershop.zip`, and set `APPLICATION_CODE_FILE_NAME` to `cornershop` (in the EC2 project it is written in small letters, in `terraform.tfvars`). Give the SQL file its own folder in the bucket too, and change its address in the Terraform files.

## See if it works

- The home page shows 12 products.
- **Which server am I on?** at the bottom shows which copy answered, and whether the connection to the database is encrypted. With two copies running, reload it and the first line changes.
- "The shelves are empty" means that the SQL file hasn't been loaded yet.
- `/.env` must answer 404.

## Good to know

- It was tested in containers on a local computer, with PHP 8.3 to 8.6 and MySQL 8.4 and 9.7. It hasn't run on AWS yet.
- It needs PHP 8.3 or newer and MySQL 8.4 or newer.
- For a database that accepts only encrypted connections, `MYSQL_ATTR_SSL_CA` must point to Amazon's certificate file. The Dockerfiles in the projects do this for you.
- Run it only behind a load balancer. It trusts what the load balancer says about the visitor.
- Keep the zip private once you've packed it, because it has your key in it.
