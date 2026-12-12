terraform {
  required_version = ">= 1.10.0"

  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 6.0"
    }
    random = {
      source  = "hashicorp/random"
      version = "~> 3.6"
    }
  }

  # Remote state in the private bucket created by infra/bootstrap.
  # The bucket name is supplied at init time:
  #   terraform init -backend-config="bucket=<TF_STATE_BUCKET>"
  # use_lockfile enables S3-native state locking (no DynamoDB table needed).
  backend "s3" {
    key          = "app/terraform.tfstate"
    encrypt      = true
    use_lockfile = true
  }
}

provider "aws" {
  region = var.aws_region

  default_tags {
    tags = local.common_tags
  }
}
