# CMake for old suites

LLVM needs a newer CMake than some suites ship. `pbuilder-hookdir/D24cmake`
drops one in `/tmp/cmake` inside the build chroot, and `debian/rules` uses
`/tmp/cmake/bin/cmake` whenever it exists.

## Why

| Date | Upstream change | Effect on old suites |
| --- | --- | --- |
| 2026-11-19 | `eb9bb7d826f8` (#223854): `cmake_minimum_required(VERSION 3.31.0)` everywhere | configure fails: `CMake 3.31.0 or higher is required`. Worked around in snapshot by `debian/patches/cmake-accept-older-than-3.31.diff` |
| 2026-11-23 | `e9d7fb7b2bcc` (#244383): drops the `CMAKE_VERSION VERSION_LESS 3.23` depfile fallback in `TableGen.cmake` / `AddMLIR.cmake` | CMake < 3.23 fails silently in `cmake -E cmake_transform_depfile` after `mlir-src-sharder` (`FAILED: .../SPIRVOpDefinitions.N.cpp`, `CIROpDefinitions.N.cpp`, no error message) |

Distro CMake versions: bullseye 3.18, focal 3.16, jammy 3.22, bookworm 3.25,
noble 3.28, trixie 3.31. The hook covers bullseye, focal, jammy and bookworm
(and the retired buster/bionic/xenial). bookworm was added on 2026-12-12: its
3.25 lacks `$<BUILD_LOCAL_INTERFACE:...>` (CMake >= 3.26), which AddLLVM/AddMLIR
now use (`Expression did not evaluate to a known generator expression`).

## Where the tarballs live

GitHub release `cmake-$VER` of this repository:
<https://github.com/opencollab/llvm-jenkins.debian.net/releases/tag/cmake-3.31.12>

    cmake-3.31.12-Linux-x86_64.tar.gz
    cmake-3.31.12-Linux-aarch64.tar.gz
    cmake-3.31.12-Linux-i386.tar.gz
    cmake-3.31.12-Linux-s390x.tar.gz
    SHA256SUMS

`$ARCH` is `uname -m` in the chroot (`i686` is mapped to `i386`). Each tarball
unpacks to a single `cmake-$VER/` directory. GitHub answers release downloads
with a 302, hence `curl -L` in the hook. A missing asset fails the hook (and
so the build), so publish all four tarballs before bumping `VER`.

The binaries are not committed to git on purpose: ~55-80 MB each would weigh
on every clone.

## Constraints for the binaries

- **glibc**: must run on the oldest suite, bullseye/focal (glibc 2.31). Build
  on bullseye.
- **OpenSSL**: bullseye and focal only have libssl1.1, jammy only libssl3.
  Build with `-DCMAKE_USE_OPENSSL=OFF` (LLVM's build does not need CMake to
  download anything). Kitware's official binaries link OpenSSL statically, so
  they are fine as is.

## How 3.31.12 was made (2026-12-03)

Source and official binaries, checked against Kitware's
`cmake-$VER-SHA-256.txt`:

```sh
V=3.31.12
B=https://github.com/Kitware/CMake/releases/download/v$V
curl -LO $B/cmake-$V.tar.gz -LO $B/cmake-$V-SHA-256.txt
```

### x86_64, aarch64: repackage Kitware's binaries

```sh
for a in x86_64 aarch64; do
  curl -LO $B/cmake-$V-linux-$a.tar.gz
  grep " cmake-$V-linux-$a.tar.gz$" cmake-$V-SHA-256.txt | sha256sum -c -
  rm -rf rp && mkdir rp && tar -C rp -zxf cmake-$V-linux-$a.tar.gz
  mv rp/cmake-$V-linux-$a rp/cmake-$V
  tar -C rp -zcf cmake-$V-Linux-$a.tar.gz cmake-$V
done
```

### i386: rootless bullseye chroot on an amd64 machine

An amd64 kernel runs i386 natively, so mmdebstrap's qemu check
(which needs `arch-test`) can be skipped. No root needed.

```sh
cat > build-in-chroot.sh <<EOF
set -ex
cd /tmp && tar zxf cmake-$V.tar.gz && cd cmake-$V
./bootstrap --prefix=/tmp/cmake-$V --parallel=\$(nproc) -- \
  -DCMAKE_BUILD_TYPE=Release -DCMAKE_USE_OPENSSL=OFF -DBUILD_TESTING=OFF
make -j\$(nproc) && make install
cd /tmp && strip cmake-$V/bin/* && tar zcf cmake-$V-Linux-i386.tar.gz cmake-$V
EOF
mmdebstrap --mode=unshare --arch=i386 --variant=apt --skip=check/qemu \
  --include=build-essential,ca-certificates \
  --customize-hook="copy-in $PWD/cmake-$V.tar.gz $PWD/build-in-chroot.sh /tmp/" \
  --customize-hook='chroot "$1" sh /tmp/build-in-chroot.sh' \
  --customize-hook="copy-out /tmp/cmake-$V-Linux-i386.tar.gz $PWD/" \
  bullseye /dev/null http://archive.debian.org/debian
```

About 4 minutes on 28 cores.

### s390x: throwaway chroot on the s390x agent

On `linux1@llvm-jenkins-s390x-1.debian.net` (focal host, no compiler
installed). A temporary debootstrap chroot keeps the agent's packages and the
`/var/cache/pbuilder/base-*.cow` untouched; `-j4` leaves room for the running
builds.

```sh
C=/tmp/cmake-s390x-chroot
sudo debootstrap --variant=buildd --include=ca-certificates bullseye $C \
  http://archive.debian.org/debian
sudo cp /tmp/cmake-$V.tar.gz $C/tmp/
sudo chroot $C sh -exc "
cd /tmp && tar zxf cmake-$V.tar.gz && cd cmake-$V
./bootstrap --prefix=/tmp/cmake-$V --parallel=4 -- \
  -DCMAKE_BUILD_TYPE=Release -DCMAKE_USE_OPENSSL=OFF -DBUILD_TESTING=OFF
make -j4 && make install
cd /tmp && strip cmake-$V/bin/* && tar zcf cmake-$V-Linux-s390x.tar.gz cmake-$V
"
cp $C/tmp/cmake-$V-Linux-s390x.tar.gz /tmp/
sudo rm -rf --one-file-system $C   # check `mount | grep $C` is empty first
```

debootstrap is slow there (~15 min on a loaded host), the build itself ~10 min.

### Check and publish

```sh
# each binary runs, and does not need libssl
tar zxf cmake-$V-Linux-$ARCH.tar.gz && cmake-$V/bin/cmake --version
ldd cmake-$V/bin/cmake | grep ssl   # must be empty

sha256sum cmake-$V-Linux-*.tar.gz > SHA256SUMS
gh release create cmake-$V -R opencollab/llvm-jenkins.debian.net --target master \
  --title "CMake $V for old suites" --notes "..." cmake-$V-Linux-*.tar.gz SHA256SUMS

# the public URLs serve the same bytes
for a in x86_64 aarch64 i386 s390x; do
  curl -fsL https://github.com/opencollab/llvm-jenkins.debian.net/releases/download/cmake-$V/cmake-$V-Linux-$a.tar.gz | sha256sum
done
```

SHA-256 of the 3.31.12 assets:

    2783adbda64b393e5249af6ea38e8cf7bd975b0fabe35255b1ab3131567481b6  cmake-3.31.12-Linux-x86_64.tar.gz
    97bd91ddfde9bee3ff79260bc8949feca57992e3da4ff1885165bf6e8dcdef14  cmake-3.31.12-Linux-aarch64.tar.gz
    cacc7800adfbc59588fc25642de387293e2f480df4dd10a37afde4d91c69e288  cmake-3.31.12-Linux-i386.tar.gz
    3bb7cc9c350eef9547b3c4cb27513e4f831e922bf5cd782e290772992a9a81fd  cmake-3.31.12-Linux-s390x.tar.gz

## Bumping the version

1. Build the four tarballs as above with the new `V`, create release
   `cmake-$V`.
2. Set `VER=` in `pbuilder-hookdir/D24cmake`.
3. Sync the hookdir on the agents: the GCE images pull the git checkout at
   boot, but the s390x agent's checkout (`/home/jenkins/llvm-jenkins.debian.net.git`)
   does not update itself.
