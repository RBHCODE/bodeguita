# Bodeguita Initial Set up.

## Requirements
- Install Docker Desktop for Mac or Windows. [Docker installation](https://docs.docker.com/get-docker/)
- DDEV tool installed locally. [DDEV Installation](https://ddev.readthedocs.io/en/latest/users/install/ddev-installation/)
- Git installed locally. [Git Installation](https://git-scm.com/book/en/v2/Getting-Started-Installing-Git)

## Preinstallation
- Create a Pantheon account. [Pantheon Account](https://pantheon.io/register)
- Ask to be added to workspace. [Bodeguita Workspace](https://dashboard.pantheon.io/workspace/c7c215f0-740b-4604-8c76-74fd2c845aef/home)
- Create a [Machine Toke](https://dashboard.pantheon.io/personal-settings/machine-tokens) in Pantheon.
- Create an SSH key in your local machine and added it to pantheon. Follow this guide [SSH Key](https://docs.pantheon.io/ssh-keys)

## Installation
- Clone the repository locally. [Clone with GIT](https://dashboard.pantheon.io/sites/6506d7af-d4ab-47b9-9132-0e4dd1bdcc31#dev/code)
- Copy ddev.config.local.yml.example to .dev/config.local.yaml and add the machine token.
- Run `ddev start` to start the project.
- Run `ddev composer install` to install the dependencies.
- Run `ddev auth ssh` to authenticate with Pantheon.
- Download the db from the Pantheon site and import it to the local environment.`ddev pull pantheon`
- Run `ddev drush bdgt:pending` to update the database.
- Run `ddev drush uli` to get the login link.

**To update the theme you should**
- Install nodejs
- Install Gulp (npm install gulp-cli -g)
- Run gulp in web/themes/custom/bodeguita

**To update the react Component you should**
- Install nodejs
- Run npm run build in web/themes/custom/bodeguita/react



## Develop tools
- [Drush](https://www.drush.org/en/master/) Cheat Sheet. [Drush Cheat Sheet](https://drushcommands.com/drush-9x/)
- [Xdebug](https://xdebug.org/) to enable it run `ddev xdebug on` and for disable run `ddev xdebug off` 

## helpful Drush Commands

- Run `ddev drush updb` to update the database.
- Run `ddev drush cim` to import the configuration.
- Run `ddev drush cex` to export the configuration.
- Run `ddev drush cr` to clear the cache.


## Other Documents

1. End Points [End Points](documentation/end-points.md)

# Composer-enabled Drupal template

This is Pantheon's recommended starting point for forking new [Drupal](https://www.drupal.org/) upstreams
that work with the Platform's Integrated Composer build process. It is also the
Platform's standard Drupal 9 upstream.

Unlike with earlier Pantheon upstreams, files such as Drupal Core that you are
unlikely to adjust while building sites are not in the main branch of the 
repository. Instead, they are referenced as dependencies that are installed by
Composer.

For more information and detailed installation guides, please visit the
Integrated Composer Pantheon documentation: https://pantheon.io/docs/integrated-composer

## Contributing

Contributions are welcome in the form of GitHub pull requests. However, the
`pantheon-upstreams/drupal-composer-managed` repository is a mirror that does not
directly accept pull requests.

Instead, to propose a change, please fork [pantheon-systems/drupal-composer-managed](https://github.com/pantheon-systems/drupal-composer-managed)
and submit a PR to that repository.
