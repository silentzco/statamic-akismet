# Changelog

All notable changes to `statamic-akismet` will be documented in this file.

## v6.1.5 - 2026-12-11

### 🐛 Fixed

- Fix spam detail page on Forms 2 [@duncanmcclean](https://github.com/duncanmcclean) (#86)

## v6.1.4 - 2026-12-01

### 🐛 Fixed

- Return spam queues as a list [@edalzell](https://github.com/edalzell) (#84)

### 🧰 Maintenance

- Bump the github-actions group with 5 updates [@[dependabot[bot]](https://github.com/apps/dependabot)](https://github.com/[dependabot[bot]](https://github.com/apps/dependabot)) (#85)
- Replace actions version updater with Dependabot [@edalzell](https://github.com/edalzell) (#83)

## v6.1.3 - 2026-10-02

### 🐛 Fixed

- Fix error when spam queue relates to a deleted form [@duncanmcclean](https://github.com/duncanmcclean) (#78)
- Fake Akismet requests in tests [@duncanmcclean](https://github.com/duncanmcclean) (#79)

### 🧰 Maintenance

- Run tests once per PR push [@edalzell](https://github.com/edalzell) (#82)
- Test against Laravel 13 and PHP 8.5 [@edalzell](https://github.com/edalzell) (#81)
- Use shared release drafter workflow [@edalzell](https://github.com/edalzell) (#80)
- Update GitHub Action Versions [@edalzell](https://github.com/edalzell) (#77)

## v6.1.2 - 2026-05-23

### 🐛 Fixed

- Fix `first_name` & `last_name` issue [@edalzell](https://github.com/edalzell) (#72)

### 🧰 Maintenance

- Update GitHub Action Versions [@edalzell](https://github.com/edalzell) (#70)
- Update GitHub Action Versions [@edalzell](https://github.com/edalzell) (#69)

## v6.1.1 - 2026-02-23

### 🐛 Fixed

- Update docs [@edalzell](https://github.com/edalzell) (#68)
- Better settings layout [@edalzell](https://github.com/edalzell) (#67)

## v6.1.0 - 2026-02-22

### 🚀 New

- Migrate config to settings [@edalzell](https://github.com/edalzell) (#66)

### 🐛 Fixed

- Fix spam detection [@edalzell](https://github.com/edalzell) (#64)
- Fix the asset build [@edalzell](https://github.com/edalzell) (#61)

## v6.0.2 - 2026-02-10

### 🚀 New

- Statamic 6 Support [@edalzell](https://github.com/edalzell) (#56)

## v6.0.1 - 2026-02-10

### 🚀 New

- Statamic 6 Support [@edalzell](https://github.com/edalzell) (#56)

## v6.0 - 2026-02-10

### 🚀 New

- Statamic 6 Support [@edalzell](https://github.com/edalzell) (#56)

## v5.1 - 2025-03-24

### 🚀 New

- Laravel 12 support [@duncanmcclean](https://github.com/duncanmcclean) (#53)

### 🧰 Maintenance

- Better permissions [@edalzell](https://github.com/edalzell) (#54)

## v5.0 - 2024-05-14

### 🚀 New

- Support Statamic 5 & Laravel 11 [@edalzell](https://github.com/edalzell) (#50)

## v4.0.1 - 2023-06-06

### 🐛 Fixed

- Use Vite [@edalzell](https://github.com/edalzell) (#46)

## v4.0.0 - 2023-06-06

- Support Statamic v4 [@edalzell](https://github.com/edalzell) (#43)

### 🐛 Fixed

- Remove not needed action [@edalzell](https://github.com/edalzell) (#45)

### 🔧 Improved

- 🔄 synced file(s) with edalzell/.github [@edalzell](https://github.com/edalzell) (#44)

## 3.1.3 - 2022-06-05

- Fix submission data

## 3.1.2 - 2022-05-25

- Fix viewing of spam

## 3.1.1 - 2022-04-21

- Fix package dependency required for L9 support

## 3.1 - 2022-04-20

- Support Laravel 9 (#39)

## 3.0.8 - 2021-09-30

- fix viewing the spam queue on Windows

## 3.0.7 - 2021-08-19

- update forma to 1.0
- security patch in laravel

## 3.0.6 - 2021-08-03

- bulk actions & delete work again (#33)
- svgs unbroken (#32)

## 3.0.5 - 2021-04-13

- security update

## 3.0.4 - 2021-01-18

- can delete spam again (#29)

## 3.0.3 - 2021-01-14

- fixed error when deleting spam (#28)
- can see spam again (#27)

## 3.0.2 - 2021-01-11

- fixed spam display
- improve spam conversion (#25)
- automatically register actions (#26)

## 3.0.1 - 2021-01-03

- PHP 8 support

## 3.0 - 2020-12-29

- can now delete spam
- add spam count to nav
- use Forma for CP config
- form selector in config
- spam now stored same as submissions, for easy reading
- migration for older spam formats

## 2.2.0 - 2020-10-24

- Support Laravel 8
- get tests going again
- mark as spam/ham
- CP config
- better spam listing
- search spam
- 

## 2.1.0 - 2020-09-16

- auto publish assets
- fix nav menu
- add permissions
- handle first & last name fields

## 2.0.0 - 2020-09-05

- Support for Statamic v3
