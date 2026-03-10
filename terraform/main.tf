provider "aws" {
  region = "ap-southeast-1"
}

module "eks" {
  source = "terraform-aws-modules/eks/aws"

  cluster_name    = "erp-cluster"
  cluster_version = "1.21"

  vpc_id  = module.vpc.vpc_id
  subnets = module.vpc.private_subnets

  node_groups = {
    application = {
      desired_capacity = 3
      max_capacity     = 5
      min_capacity     = 2

      instance_type = "t3.medium"
    }
  }
}

module "vpc" {
  source = "terraform-aws-modules/vpc/aws"

  name = "erp-vpc"
  cidr = "10.0.0.0/16"

  azs             = ["ap-southeast-1a", "ap-southeast-1b"]
  private_subnets = ["10.0.1.0/24", "10.0.2.0/24"]
  public_subnets  = ["10.0.101.0/24", "10.0.102.0/24"]

  enable_nat_gateway = true
}

module "rds" {
  source = "terraform-aws-modules/rds/aws"

  identifier = "erp-rds"

  engine            = "postgres"
  engine_version    = "12.15"
  instance_class    = "db.t3.medium"
  allocated_storage = 20

  db_name  = "erp"
  username = "admin"
  port     = "5432"

  vpc_security_group_ids = [module.vpc.default_security_group_id]
  subnet_ids             = module.vpc.private_subnets

  family = "postgres12"

  # PostgreSQL specific parameters
  parameters = [
    {
      name  = "client_encoding"
      value = "UTF8"
    },
    {
      name  = "timezone"
      value = "UTC"
    }
  ]
}

module "elasticache" {
  source = "terraform-aws-modules/elasticache/aws"

  cluster_id = "erp-redis"
  engine     = "redis"
  node_type  = "cache.t3.micro"

  num_cache_nodes = 1
  port            = 6379

  subnet_ids            = module.vpc.private_subnets
  security_group_ids    = [module.vpc.default_security_group_id]
}