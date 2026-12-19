<?php
function buildFullPath($distro, $pathSuffix) {
    $base = "/data/apt/www";
    return ($distro != "unstable")
        ? "{$base}/{$distro}/dists/llvm-toolchain-{$distro}{$pathSuffix}"
        : "{$base}/{$distro}/dists/llvm-toolchain{$pathSuffix}";
}

function getLastUpdate($distro) {
    $fullpath = buildFullPath($distro, "/Release");
    $handle = fopen($fullpath, "r");
    if (!$handle) return null;

    while (($line = fgets($handle)) !== false) {
        if (preg_match("/^Date: (.*)/", $line, $matches)) {
            fclose($handle);
            return $matches[1];
        }
    }

    fclose($handle);
    return null; // Return null if the date line isn't found
}

function getLastRevision($distro) {
    $fullpath = buildFullPath($distro, "/main/binary-amd64/Packages");
    $handle = fopen($fullpath, "r");
    if (!$handle) return null;

    while (($line = fgets($handle)) !== false) {
        if (preg_match("/^Version: .*~\+\+(.*)-/", $line, $matches)) {
            fclose($handle);
            return str_replace("++", "", $matches[1]);
        }
    }

    fclose($handle);
    return null; // Return null if the version line isn't found
}

$stableBranch="22";
$qualificationBranch="23";
$devBranch="24";
$isQualification=false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LLVM Debian/Ubuntu packages</title>
  <meta name="description" content="Debian and Ubuntu nightly apt packages for LLVM, Clang and the whole LLVM toolchain.">
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<header class="site-header">
  <div class="site-header__inner">
    <span class="site-header__brand">apt.llvm.org<span class="dot">.</span></span>
    <nav class="site-nav" id="site-nav" aria-label="Sections"></nav>
  </div>
</header>

<div class="rel_title">
  LLVM Debian/Ubuntu nightly packages
</div>

<div class="rel_container">

<div class="rel_section">Download</div>

<div class="rel_boxtext">

<p>The goal is to provide <a href="https://www.debian.org/releases/">Debian</a> and <a href="https://www.releases.ubuntu.com/">Ubuntu</a> nightly packages ready to be installed with minimal impact on the distribution.<br />Packages are available for amd64, i386 (Debian only), s390x and arm64 (aka aarch64). This for both the stable, <?php if ($isQualification) {?>qualification<?php } else {?>old-stable<?php } ?> and development branches (currently <?=$stableBranch?>, <?=$qualificationBranch?> and <?=$devBranch?>).</p>
<p>Packages are built using stage2 and extremely similar to the one shipping in Debian & Ubuntu.</p>
<p><b>Version &amp; distribution support policy:</b> on a best-effort basis, we provide:</p>
<ul>
<li>main (the development branch)</li>
<li>the last 2 LLVM releases</li>
<li>all currently supported Debian &amp; Ubuntu versions (with the exception that we may stop maintaining old LTS releases if this becomes too hard or complex to maintain)</li>
</ul>
<p>The packages provide <a href="https://llvm.org/">LLVM</a> + <a href="https://clang.llvm.org/">Clang</a> + <a href="https://compiler-rt.llvm.org/">compiler-rt</a> + <a href="https://polly.llvm.org/">polly</a> + <a href="https://lldb.llvm.org/">LLDB</a> + <a href="https://lld.llvm.org/">LLD</a> + <a href="https://llvm.org/docs/LibFuzzer.html">libFuzzer</a> + <a href="https://libcxx.llvm.org/">libc++</a> + <a href="https://libcxxabi.llvm.org/">libc++abi</a> + <a href="https://openmp.llvm.org/">openmp</a> + <a href="https://libclc.llvm.org/">libclc</a> + <a href="https://github.com/llvm/llvm-project/tree/main/libunwind">libunwind</a> + <a href="https://mlir.llvm.org/">MLIR</a> + <a href="https://github.com/llvm/llvm-project/tree/main/bolt">BOLT</a> + <a href="https://flang.llvm.org/docs/">flang</a> + <a href="https://libc.llvm.org/">libc</a> + wasm support</p>
</div>
<div class="rel_section">News</div>

<div class="rel_boxtext">
The work on apt.llvm.org has been partially supported by the OpenSSF, Google, & The Linux Foundation.<br />
This platform serves more than 124tb of packages every month and is used by various actors like the Linux Kernel, TensorFlow, etc and referenced more than 24k times on Github.<br />
The main goal of this support is to improve the security and sustainability of this platform. Previously we were running on an old rack that was no longer supported, and sooner or later would have failed. Now we're running on a <a href="https://blog.llvm.org/posts/2021-11-02-apt.llvm.org-moving-from-physical-server-to-the-cloud/">cloud-based build platform</a> where the cloud provider is keeping the hardware up-to-date.<br />
We deployed sigstore support, which makes it easier for users to verify that the packages came from us and to detect potential malicious signatures. We even contributed upstream to sigstore, helping future users of sigstore.<br />
In parallel, we continued to ship new releases, enable new features (bolt, etc) etc.<br />
<br />
Aug 26th 2026 - LLVM 23.1.0 released, branch 23 is now stable<br />
Aug 9th 2026 - Ubuntu Questing (25.10) disabled (EOL)<br />
Jul 15th 2026 - Snapshot becomes 24, branch 23 created<br />
May 20th 2026 - Ubuntu Resolute (26.04) enabled<br />
Feb 19th 2026 - https://apt.llvm.org/llvm-snapshot.gpg.key has been updated to support sha512<br />
Jan 10th 2026 - Snapshot becomes 23, branch 22 created<br />
Nov 24th 2025 - Ubuntu Questing (25.10) enabled<br />
Sep 14th 2025 - Ubuntu Oracular (24.10) disabled (EOL)<br />
Sep 9th 2025 - Debian Buster disabled (EOL)<br />
Aug 4th 2025 - Snapshot becomes 22, branch 21 created<br />
Apr 1st 2025 - Ubuntu Plucky (25.04) enabled<br />
Feb 1st 2025 - Snapshot becomes 21, branch 20 created<br />
Nov 25th 2024 - Ubuntu Lunar (23.04) disabled (EOL)<br />
Nov 21th 2024 - Ubuntu Mantic (23.10) disabled (EOL)<br />
Oct 19th 2024 - Ubuntu Oracular (24.10) enabled<br />
Oct 19th 2024 - Ubuntu Bionic (18.04) disabled (EOL)<br />
Jul 29th 2024 - Snapshot becomes 20, branch 19 created<br />
Mar 22nd 2024 - Ubuntu Noble (24.04) enabled<br />
Feb 20th 2024 - Add libllvmlibc-18-dev as new package<br />
Jan 25th 2024 - Snapshot becomes 19, branch 18 created<br />
Sep 18th 2023 - Ubuntu Mantic (23.10) enabled<br />
Sep 14th 2023 - Ubuntu Kinetic (22.10) disabled (EOL)<br />
Jul 26th 2023 - Snapshot becomes 18, branch 17 created<br />
Jun 04th 2023 - Debian bookworm (12) enabled as a new distro<br />
Mar 22nd 2023 - Ubuntu Lunar (23.04) enabled<br />
Jan 03rd 2023 - libclang-common-X.Y-dev split into: libclang-rt-X.Y-dev, libpolly-X.Y-dev, libclang-rt-X.Y-dev-wasm32 and libclang-rt-X.Y-dev-wasm64<br />
Jan 03rd 2023 - Support of wasm improved with new packages: libc++-X.Y-dev-wasm32, libc++abi-X.Y-dev-wasm32, libclang-rt-X.Y-dev-wasm32 and libclang-rt-X.Y-dev-wasm64 (recent distros)<br />
Jan 03rd 2023 - flang packages added<br />
</div>

<div class="rel_section" id="llvmsh">Automatic installation script</div>
<div class="rel_boxtext">
For convenience there is an automatic installation script available that installs LLVM for you.<br />

To install the latest stable version:
<pre>
bash -c "$(wget -O - https://apt.llvm.org/llvm.sh)"
</pre>
<br />

To install a specific version of LLVM:
<pre>
wget https://apt.llvm.org/llvm.sh
chmod +x llvm.sh
sudo ./llvm.sh &lt;version number&gt;
</pre>

To install all apt.llvm.org packages at once:
<pre>
wget https://apt.llvm.org/llvm.sh
chmod +x llvm.sh
sudo ./llvm.sh &lt;version number&gt; all
# or
sudo ./llvm.sh all
</pre>
</div>

<div class="rel_section">Debian</div>

<div class="rel_boxtext">

Bullseye (Debian 11 - <a href="https://wiki.debian.org/DebianOldOldStable">oldoldstable</a>) - <small>Last update : <?=getLastUpdate("bullseye");?> / Revision: <?=getLastRevision("bullseye")?></small>
<br /><small>Save as /etc/apt/sources.list.d/llvm-toolchain-bullseye.list</small>
<pre>
deb [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/bullseye/ llvm-toolchain-bullseye main
deb-src [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/bullseye/ llvm-toolchain-bullseye main

# <?=$stableBranch?>

deb [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/bullseye/ llvm-toolchain-bullseye-<?=$stableBranch?> main
deb-src [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/bullseye/ llvm-toolchain-bullseye-<?=$stableBranch?> main

# <?=$qualificationBranch?>

deb [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/bullseye/ llvm-toolchain-bullseye-<?=$qualificationBranch?> main
deb-src [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/bullseye/ llvm-toolchain-bullseye-<?=$qualificationBranch?> main
</pre>

Bookworm (Debian 12 - <a href="https://wiki.debian.org/DebianOldStable">oldstable</a>) - <small>Last update : <?=getLastUpdate("bookworm");?> / Revision: <?=getLastRevision("bookworm")?></small>
<br /><small>Save as /etc/apt/sources.list.d/llvm-toolchain-bookworm.sources</small>
<pre>
Types: deb deb-src
URIs: http://apt.llvm.org/bookworm/
Suites: llvm-toolchain-bookworm
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$stableBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/bookworm/
Suites: llvm-toolchain-bookworm-<?=$stableBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$qualificationBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/bookworm/
Suites: llvm-toolchain-bookworm-<?=$qualificationBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc
</pre>

Trixie (Debian 13 - <a href="https://wiki.debian.org/DebianStable">stable</a>) - <small>Last update : <?=getLastUpdate("trixie");?> / Revision: <?=getLastRevision("trixie")?></small>
<br /><small>Save as /etc/apt/sources.list.d/llvm-toolchain-trixie.sources</small>
<pre>
Types: deb deb-src
URIs: http://apt.llvm.org/trixie/
Suites: llvm-toolchain-trixie
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$stableBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/trixie/
Suites: llvm-toolchain-trixie-<?=$stableBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$qualificationBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/trixie/
Suites: llvm-toolchain-trixie-<?=$qualificationBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc
</pre>

Forky / sid (Debian 14 - <a href="https://wiki.debian.org/DebianUnstable">unstable</a>) - <small>Last update : <?=getLastUpdate("unstable");?> / Revision: <?=getLastRevision("unstable")?></small>
<!--# Need Debian experimental too-->
<br /><small>Save as /etc/apt/sources.list.d/llvm-toolchain-unstable.sources</small>
<pre>
Types: deb deb-src
URIs: http://apt.llvm.org/unstable/
Suites: llvm-toolchain
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$stableBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/unstable/
Suites: llvm-toolchain-<?=$stableBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$qualificationBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/unstable/
Suites: llvm-toolchain-<?=$qualificationBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc
</pre>

</div>
<div class="rel_section">Ubuntu</div>
<div class="rel_boxtext">
Precise, Quantal, Raring, Saucy, Utopic, Artful, Cosmic, Eoan, bionic and Trusty are no longer supported by Ubuntu. Repo remains available but not updated.<br />
<br />
<!--<br />
As i386 isn't supported by Ubuntu anymore, apt.llvm.org isn't either.<br />
<br />
Bionic LTS (18.04) - <small>Last update : <?=getLastUpdate("bionic");?> / Revision: <?=getLastRevision("bionic")?></small>
<pre>
deb http://apt.llvm.org/bionic/ llvm-toolchain-bionic main
deb-src http://apt.llvm.org/bionic/ llvm-toolchain-bionic main
# Needs 'sudo add-apt-repository ppa:ubuntu-toolchain-r/test' for libstdc++ with C++20 support

# <?=$stableBranch?>

deb http://apt.llvm.org/bionic/ llvm-toolchain-bionic-<?=$stableBranch?> main
deb-src http://apt.llvm.org/bionic/ llvm-toolchain-bionic-<?=$stableBranch?> main

# <?=$qualificationBranch?>

deb http://apt.llvm.org/bionic/ llvm-toolchain-bionic-<?=$qualificationBranch?> main
deb-src http://apt.llvm.org/bionic/ llvm-toolchain-bionic-<?=$qualificationBranch?> main
</pre>
-->
Focal (20.04) LTS - <small>Last update : <?=getLastUpdate("focal");?> / Revision: <?=getLastRevision("focal")?></small>
<br /><small>Save as /etc/apt/sources.list.d/llvm-toolchain-focal.list</small>
<pre>
deb [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/focal/ llvm-toolchain-focal main
deb-src [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/focal/ llvm-toolchain-focal main

# <?=$stableBranch?>

deb [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/focal/ llvm-toolchain-focal-<?=$stableBranch?> main
deb-src [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/focal/ llvm-toolchain-focal-<?=$stableBranch?> main

# <?=$qualificationBranch?>

deb [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/focal/ llvm-toolchain-focal-<?=$qualificationBranch?> main
deb-src [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/focal/ llvm-toolchain-focal-<?=$qualificationBranch?> main
</pre>

Jammy (22.04) LTS - <small>Last update : <?=getLastUpdate("jammy");?> / Revision: <?=getLastRevision("jammy")?></small>
<br /><small>Save as /etc/apt/sources.list.d/llvm-toolchain-jammy.list</small>
<pre>
deb [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/jammy/ llvm-toolchain-jammy main
deb-src [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/jammy/ llvm-toolchain-jammy main

# <?=$stableBranch?>

deb [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/jammy/ llvm-toolchain-jammy-<?=$stableBranch?> main
deb-src [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/jammy/ llvm-toolchain-jammy-<?=$stableBranch?> main

# <?=$qualificationBranch?>

deb [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/jammy/ llvm-toolchain-jammy-<?=$qualificationBranch?> main
deb-src [signed-by=/etc/apt/keyrings/apt_llvm_org.asc] http://apt.llvm.org/jammy/ llvm-toolchain-jammy-<?=$qualificationBranch?> main
</pre>

Noble (24.04) - <small>Last update : <?=getLastUpdate("noble");?> / Revision: <?=getLastRevision("noble")?></small>
<br /><small>Save as /etc/apt/sources.list.d/llvm-toolchain-noble.sources</small>
<pre>
Types: deb deb-src
URIs: http://apt.llvm.org/noble/
Suites: llvm-toolchain-noble
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$stableBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/noble/
Suites: llvm-toolchain-noble-<?=$stableBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$qualificationBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/noble/
Suites: llvm-toolchain-noble-<?=$qualificationBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc
</pre>

Plucky (25.04) - <small>Last update : <?=getLastUpdate("plucky");?> / Revision: <?=getLastRevision("plucky")?></small>
<br /><small>Save as /etc/apt/sources.list.d/llvm-toolchain-plucky.sources</small>
<pre>
Types: deb deb-src
URIs: http://apt.llvm.org/plucky/
Suites: llvm-toolchain-plucky
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$stableBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/plucky/
Suites: llvm-toolchain-plucky-<?=$stableBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$qualificationBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/plucky/
Suites: llvm-toolchain-plucky-<?=$qualificationBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc
</pre>

Resolute (26.04) - <small>Last update : <?=getLastUpdate("resolute");?> / Revision: <?=getLastRevision("resolute")?></small>
<br /><small>Save as /etc/apt/sources.list.d/llvm-toolchain-resolute.sources</small>
<pre>
Types: deb deb-src
URIs: http://apt.llvm.org/resolute/
Suites: llvm-toolchain-resolute
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$stableBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/resolute/
Suites: llvm-toolchain-resolute-<?=$stableBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc

# <?=$qualificationBranch?>

Types: deb deb-src
URIs: http://apt.llvm.org/resolute/
Suites: llvm-toolchain-resolute-<?=$qualificationBranch . PHP_EOL?>
Components: main
Signed-By: /etc/apt/keyrings/apt_llvm_org.asc
</pre>
</div>
<a href="#" id="default_pkg" style="visibility: hidden">default_pkg</a>
<div class="rel_section">Default packages</div>
<div class="rel_boxtext">
          To make sure always the most recent versions of the packages are installed, we are providing some default packages.<br />To install all of them (currently version <?=$devBranch?>):
<p class="www_code">
        apt-get install clang-format clang-tidy clang-tools clang clangd libc++-dev libc++1 libc++abi-dev libc++abi1 libclang-dev libclang1 liblldb-dev libllvm-ocaml-dev libomp-dev libomp5 lld lldb llvm-dev llvm-runtime llvm python3-clang
</p>
<br />
<b>"Unable to satisfy dependencies"?</b> If a branch is also in your distribution, apt may mix sources. Select the apt.llvm.org release:
<p class="www_code">
        apt-get install -t llvm-toolchain-<?=$qualificationBranch?> clang-<?=$qualificationBranch?> libclang-<?=$qualificationBranch?>-dev llvm-<?=$qualificationBranch?>-dev
</p>
</div>

<a href="#" id="install_stable" style="visibility: hidden">install_stable</a>
<div class="rel_section">Install<br />(<?php if (!$isQualification) {?>old-<?php } ?>stable branch)</div>
<div class="rel_boxtext">
<?php
include("signature.inc")
?>

To install just clang, lld and lldb (<?=$stableBranch?> release):
  <p class="www_code">
apt-get install clang-<?=$stableBranch?> lldb-<?=$stableBranch?> lld-<?=$stableBranch?>
</p>
<br />
To install all key packages:<br />
<p class="www_code">
<b># LLVM</b><br />
apt-get install libllvm-<?=$stableBranch?>-ocaml-dev libllvm<?=$stableBranch?> llvm-<?=$stableBranch?> llvm-<?=$stableBranch?>-dev llvm-<?=$stableBranch?>-doc llvm-<?=$stableBranch?>-examples llvm-<?=$stableBranch?>-runtime<br />
<b># Clang and co</b><br />
apt-get install clang-<?=$stableBranch?> clang-tools-<?=$stableBranch?> clang-<?=$stableBranch?>-doc libclang-common-<?=$stableBranch?>-dev libclang-<?=$stableBranch?>-dev libclang1-<?=$stableBranch?> clang-format-<?=$stableBranch?> python3-clang-<?=$stableBranch?> clangd-<?=$stableBranch?> clang-tidy-<?=$stableBranch?> <br />
<b># compiler-rt</b><br />
apt-get install libclang-rt-<?=$stableBranch?>-dev<br />
<b># polly</b><br />
apt-get install libpolly-<?=$stableBranch?>-dev<br />
<b># libfuzzer</b><br />
apt-get install libfuzzer-<?=$stableBranch?>-dev<br />
<b># lldb</b><br />
apt-get install lldb-<?=$stableBranch?><br />
<b># lld (linker)</b><br />
apt-get install lld-<?=$stableBranch?><br />
<b># libc++</b><br />
apt-get install libc++-<?=$stableBranch?>-dev libc++abi-<?=$stableBranch?>-dev<br />
<b># OpenMP</b><br />
apt-get install libomp-<?=$stableBranch?>-dev<br />
<b># libclc</b><br />
apt-get install libclc-<?=$stableBranch?>-dev<br />
<b># libunwind</b><br />
apt-get install libunwind-<?=$stableBranch?>-dev<br />
<b># mlir</b><br />
apt-get install libmlir-<?=$stableBranch?>-dev mlir-<?=$stableBranch?>-tools<br />
<b># bolt</b><br />
apt-get install libbolt-<?=$stableBranch?>-dev bolt-<?=$stableBranch?><br />
<b># flang</b><br />
apt-get install flang-<?=$stableBranch?><br />
<b># wasm support</b><br />
apt-get install libclang-rt-<?=$stableBranch?>-dev-wasm32 libclang-rt-<?=$stableBranch?>-dev-wasm64 libc++-<?=$stableBranch?>-dev-wasm32 libc++abi-<?=$stableBranch?>-dev-wasm32<br />
<!--<b># LLVM libc</b><br />
apt-get install libllvmlibc-<?=$stableBranch?>-dev-->
</p>
</div>

<a href="#" id="install_qualification" style="visibility: hidden">install_qualification</a>

<div class="rel_section">Install<br />(<?php if ($isQualification) {?>qualification<?php } else {?>stable<?php } ?> branch)</div>
<div class="rel_boxtext">
<?php
include("signature.inc")
?>

To install just clang, lld and lldb (<?=$qualificationBranch?> release):
  <p class="www_code">
apt-get install clang-<?=$qualificationBranch?> lldb-<?=$qualificationBranch?> lld-<?=$qualificationBranch?>
</p>
<br />
To install all key packages:<br />
<p class="www_code">
<b># LLVM</b><br />
apt-get install libllvm-<?=$qualificationBranch?>-ocaml-dev libllvm<?=$qualificationBranch?> llvm-<?=$qualificationBranch?> llvm-<?=$qualificationBranch?>-dev llvm-<?=$qualificationBranch?>-doc llvm-<?=$qualificationBranch?>-examples llvm-<?=$qualificationBranch?>-runtime<br />
<b># Clang and co</b><br />
apt-get install clang-<?=$qualificationBranch?> clang-tools-<?=$qualificationBranch?> clang-<?=$qualificationBranch?>-doc libclang-common-<?=$qualificationBranch?>-dev libclang-<?=$qualificationBranch?>-dev libclang1-<?=$qualificationBranch?> clang-format-<?=$qualificationBranch?> python3-clang-<?=$qualificationBranch?> clangd-<?=$qualificationBranch?> clang-tidy-<?=$qualificationBranch?><br />
<b># compiler-rt</b><br />
apt-get install libclang-rt-<?=$qualificationBranch?>-dev<br />
<b># polly</b><br />
apt-get install libpolly-<?=$qualificationBranch?>-dev<br />
<b># libfuzzer</b><br />
apt-get install libfuzzer-<?=$qualificationBranch?>-dev<br />
<b># lldb</b><br />
apt-get install lldb-<?=$qualificationBranch?><br />
<b># lld (linker)</b><br />
apt-get install lld-<?=$qualificationBranch?><br />
<b># libc++</b><br />
apt-get install libc++-<?=$qualificationBranch?>-dev libc++abi-<?=$qualificationBranch?>-dev<br />
<b># OpenMP</b><br />
apt-get install libomp-<?=$qualificationBranch?>-dev<br />
<b># libclc</b><br />
apt-get install libclc-<?=$qualificationBranch?>-dev<br />
<b># libunwind</b><br />
apt-get install libunwind-<?=$qualificationBranch?>-dev<br />
<b># mlir</b><br />
apt-get install libmlir-<?=$qualificationBranch?>-dev mlir-<?=$qualificationBranch?>-tools<br />
<b># bolt</b><br />
apt-get install libbolt-<?=$qualificationBranch?>-dev bolt-<?=$qualificationBranch?><br />
<b># flang</b><br />
apt-get install flang-<?=$qualificationBranch?><br />
<b># wasm support</b><br />
apt-get install libclang-rt-<?=$qualificationBranch?>-dev-wasm32 libclang-rt-<?=$qualificationBranch?>-dev-wasm64 libc++-<?=$qualificationBranch?>-dev-wasm32 libc++abi-<?=$qualificationBranch?>-dev-wasm32<br />
<b># LLVM libc</b><br />
apt-get install libllvmlibc-<?=$qualificationBranch?>-dev
</p>

</div>


<a href="#" id="install_dev" style="visibility: hidden">install_dev</a>
<div class="rel_section">Install<br />(development branch)</div>
<div class="rel_boxtext">

<?php
include("signature.inc")
?>

We also provide meta packages to move from a major version to the other.<br />
For example, to automatically upgrade to the current major:
  <p class="www_code">
apt-get install clang lld # clang-<?=$devBranch?> lld-<?=$devBranch?> can be added to automatically install the most recent version of the package.
  </p>
<br />
To install just clang, lld and lldb (<?=$devBranch?> release):
  <p class="www_code">
apt-get install clang-<?=$devBranch?> lldb-<?=$devBranch?> lld-<?=$devBranch?>
</p>
<br />
To install all key packages:<br />
<p class="www_code">
<b># LLVM</b><br />
apt-get install libllvm-<?=$devBranch?>-ocaml-dev libllvm<?=$devBranch?> llvm-<?=$devBranch?> llvm-<?=$devBranch?>-dev llvm-<?=$devBranch?>-doc llvm-<?=$devBranch?>-examples llvm-<?=$devBranch?>-runtime<br />
<b># Clang and co</b><br />
apt-get install clang-<?=$devBranch?> clang-tools-<?=$devBranch?> clang-<?=$devBranch?>-doc libclang-common-<?=$devBranch?>-dev libclang-<?=$devBranch?>-dev libclang1-<?=$devBranch?> clang-format-<?=$devBranch?> python3-clang-<?=$devBranch?> clangd-<?=$devBranch?> clang-tidy-<?=$devBranch?><br />
<b># compiler-rt</b><br />
apt-get install libclang-rt-<?=$devBranch?>-dev<br />
<b># polly</b><br />
apt-get install libpolly-<?=$devBranch?>-dev<br />
<b># libfuzzer</b><br />
apt-get install libfuzzer-<?=$devBranch?>-dev<br />
<b># lldb</b><br />
apt-get install lldb-<?=$devBranch?><br />
<b># lld (linker)</b><br />
apt-get install lld-<?=$devBranch?><br />
<b># libc++</b><br />
apt-get install libc++-<?=$devBranch?>-dev libc++abi-<?=$devBranch?>-dev<br />
<b># OpenMP</b><br />
apt-get install libomp-<?=$devBranch?>-dev<br />
<b># libclc</b><br />
apt-get install libclc-<?=$devBranch?>-dev<br />
<b># libunwind</b><br />
apt-get install libunwind-<?=$devBranch?>-dev<br />
<b># mlir</b><br />
apt-get install libmlir-<?=$devBranch?>-dev mlir-<?=$devBranch?>-tools<br />
<b># bolt</b><br />
apt-get install libbolt-<?=$devBranch?>-dev bolt-<?=$devBranch?><br />
<b># flang</b><br />
apt-get install flang-<?=$devBranch?><br />
<b># wasm support</b><br />
apt-get install libclang-rt-<?=$devBranch?>-dev-wasm32 libclang-rt-<?=$devBranch?>-dev-wasm64 libc++-<?=$devBranch?>-dev-wasm32 libc++abi-<?=$devBranch?>-dev-wasm32<br />
<b># LLVM libc</b><br />
apt-get install libllvmlibc-<?=$devBranch?>-dev
</p>

</div>

<div id="sigstore" class="rel_section">Verification using sigstore</div>

<div class="rel_boxtext">
The source packages (.dsc files) are signed and recorded in the <a href="https://sigstore.github.io/">sigstore/rekor</a> transparency log.
A .dsc lists the SHA-256 of its tarballs, so checking the .dsc also covers them (dpkg-source -x checks these sums when unpacking).<br />
Get rekor-cli from its <a href="https://github.com/sigstore/rekor/releases">release page</a>:
<p class="www_code">
wget -O rekor https://github.com/sigstore/rekor/releases/latest/download/rekor-cli-linux-amd64<br />
chmod +x rekor<br />
</p>
Then check a file with "rekor verify". The signatures are PGP, so pass --type rekord --pki-format pgp (recent rekor-cli releases assume x509 keys by default):
<p class="www_code">
file="llvm-toolchain-10_10.0.1~%2b%2b20210327072807%2bef32c611aa21-1~exp1~20210327183412.212.dsc"<br />
url="https://apt.llvm.org/unstable/pool/main/l/llvm-toolchain-10/$file"<br />
sig_file="$url.asc"<br />
wget --quiet https://apt.llvm.org/sigstore.public.key<br />
./rekor verify --rekor_server https://rekor.sigstore.dev --type rekord --pki-format pgp --signature $sig_file --public-key sigstore.public.key --artifact $url<br />
echo $?<br />
</p>
<br />

Or list the log entries for a file with "rekor search". This only shows that entries exist; "rekor verify" is what checks the signature against our key:
<p class="www_code">
file="llvm-toolchain-10_10.0.1~++20210327072807+ef32c611aa21.orig.tar.xz"<br />
url="https://apt.llvm.org/unstable/pool/main/l/llvm-toolchain-10/$file"<br />
wget --quiet $url<br />
sha=$(sha256sum $file|awk '{print $1}')<br />
./rekor search --sha sha256:$sha --rekor_server https://rekor.sigstore.dev<br />
</p>

</div>

<div class="rel_section">Technical aspects</div>
<div class="rel_boxtext">
Packages are rebuilt against the trunk of the various LLVM projects.<br />
They are rebuilt through a Jenkins instance:<br />
<a href="https://llvm-jenkins.debian.net">https://llvm-jenkins.debian.net</a>

<h2>Bugs</h2>
Bugs should be reported on the <a href="https://github.com/llvm/llvm-project/labels/packaging">LLVM bug tracker</a> (label: packaging).

<h2>Workflow</h2>
     Twice a day, each jenkins job will checkout the debian/ directory necessary to build the packages. The repository is available on the Debian hosting infrastructure:
<a href="https://salsa.debian.org/pkg-llvm-team/llvm-toolchain/">https://salsa.debian.org/pkg-llvm-team/llvm-toolchain/</a>.
<br />
Sources of this page, llvm.sh and others scripts are available on github:<br />
<a href="https://github.com/opencollab/llvm-jenkins.debian.net/">https://github.com/opencollab/llvm-jenkins.debian.net/</a>
<br />
In the <i>llvm-toolchain-*-source</i>, the following tasks will be performed:
<ul>
<li>upstream sources will be checkout</li>
     <li>The tarball will be created. It is named: llvm-toolchain-X_X.Y.Z~++DATE+UPSTREAM_COMMIT_HASH.orig.tar.xz</li>
<li>Debian .dsc package description is created</li>
<li>Start the jenkins job <i>llvm-toolchain-X-binary</i></li>
</ul>
Then, the job <i>llvm-toolchain-X-binary</i> will:
<ul>
<li>Create a chroot using cowbuilder or update it if it already exists</li>
<li>Build all the packages</li>
<li>Launch lintian, the Debian static analyzer</li>
<li>Publish the result on the LLVM repository</li>
</ul>
Note that a <a href="https://salsa.debian.org/pkg-llvm-team/llvm-toolchain/tree/snapshot/debian/patches/">few patches</a> are applied over the
LLVM tarballs (and should be merged upstream at some point).
</div>

<div class="rel_section">Extra</div>

<div class="rel_boxtext">
With the Jenkins instance, several reports are produced:
<ul>
<li><a href="https://llvm.org/reports/scan-build/">Scan build report</a></li>
<li><a href="https://scan.coverity.com/projects/llvm">Coverity reports</a></li>
</ul>
</div>

<div class="rel_section">
Building the latest nightly snapshot
</div>

<div class="rel_boxtext">
  <a href="./building-pkgs.php">Building LLVM packages from source</a> is documented in a dedicated page.
</div>

<!--
<div class="rel_section">News</div>

<div class="rel_boxtext">
Nov 01st 2020 - Ubuntu Groovy (20.10) & Hirsute (21.04) support<br />
Nov 01st 2020 - Ubuntu Eoan disabled (EOL)<br />
Jul 15th 2020 - Snapshot becomes 12, branch 11 created<br />
Apr 14th 2020 - Ubuntu Disco disabled (EOL)<br />
Apr 06th 2020 - Ubuntu Focal (20.04) support<br />
Jan 23th 2020 - Snapshot becomes 11, branch 10 created<br />
Jan 19th 2020 - Ubuntu Cosmic disabled (EOL)<br />
Oct 30th 2019 - Ubuntu Eoan (19.10) support<br />
Aug 20th 2019 - Ubuntu Trusty disabled (EOL)<br />
Aug 01st 2019 - Snapshot becomes 10, branch 9 created<br />
Apr 07th 2019 - Debian buster (10) added<br />
Apr 06th 2019 - Debian Jessie (oldstable) <a href="https://lists.debian.org/debian-backports-announce/2018/07/msg00000.html">no longer</a> maintained<br />
Jan 19th 2019 - Branch 8 created<br />
Jan 19th 2019 - Ubuntu Disco (19.04) support<br />
Jan 19th 2019 - Artful jobs disabled (but packages still available)<br />
</div>
-->

<p style="font-size: smaller;">
     Contact: <a href="mailto:sylvestre@debian.org">Sylvestre Ledru</a>
<br />Hosting by LLVM Foundation / CDN by <a href="http://www.fastly.com">Fastly</a>
</p>

</div> <!-- rel_container -->

<!--#include virtual="../attrib.incl" -->

<script>
(function () {
  // Build the sticky section navigation from the page's sections
  var slug = function (t) {
    return t.toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "");
  };
  var nav = document.getElementById("site-nav");
  var sections = document.querySelectorAll(".rel_section");

  // Assign an id to every section so all in-page anchors keep working,
  // but only show a curated, short-labelled subset in the top bar.
  var menu = [
    { match: "Download", label: "Download" },
    { match: "Automatic installation", label: "Install script" },
    { match: "Debian", label: "Debian" },
    { match: "Ubuntu", label: "Ubuntu" },
    { match: "stable branch", label: "Install" },
    { match: "sigstore", label: "Verify" },
    { match: "Technical", label: "Technical" }
  ];
  var used = {};

  sections.forEach(function (sec) {
    var text = sec.textContent.replace(/\s+/g, " ").trim();
    if (!sec.id) sec.id = slug(text);

    for (var i = 0; i < menu.length; i++) {
      var m = menu[i];
      if (used[m.label]) continue;
      if (text.toLowerCase().indexOf(m.match.toLowerCase()) !== -1) {
        used[m.label] = true;
        var a = document.createElement("a");
        a.href = "#" + sec.id;
        a.textContent = m.label;
        nav.appendChild(a);
        break;
      }
    }
  });

  // Add a copy-to-clipboard button to every code block
  var blocks = document.querySelectorAll("pre, .www_code");
  blocks.forEach(function (block) {
    var wrap = document.createElement("div");
    wrap.className = "code-wrap";
    block.parentNode.insertBefore(wrap, block);
    wrap.appendChild(block);

    var btn = document.createElement("button");
    btn.type = "button";
    btn.className = "copy-btn";
    btn.textContent = "Copy";
    wrap.appendChild(btn);

    btn.addEventListener("click", function () {
      var text = block.innerText.trim();
      navigator.clipboard.writeText(text).then(function () {
        btn.textContent = "Copied!";
        btn.classList.add("copied");
        setTimeout(function () {
          btn.textContent = "Copy";
          btn.classList.remove("copied");
        }, 1500);
      });
    });
  });
})();
</script>

</body>
</html>
