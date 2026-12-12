data "aws_caller_identity" "current" {}

data "aws_vpc" "default" {
  default = true
}

# Latest Ubuntu 24.04 LTS image published by Canonical.
data "aws_ami" "ubuntu" {
  most_recent = true
  owners      = ["099720109477"]

  filter {
    name   = "name"
    values = ["ubuntu/images/hvm-ssd-gp3/ubuntu-noble-24.04-amd64-server-*"]
  }

  filter {
    name   = "virtualization-type"
    values = ["hvm"]
  }
}

locals {
  name       = "${var.project}-${var.environment}"
  account_id = data.aws_caller_identity.current.account_id

  resources_bucket = "${var.project}-resources-${local.account_id}"
  artifacts_bucket = "${var.project}-artifacts-${local.account_id}"
  param_prefix     = "/${var.project}/${var.environment}"

  common_tags = {
    Project     = var.project
    Environment = var.environment
    Owner       = var.owner
    ManagedBy   = "terraform"
    Course      = "CNW2203"
  }
}
