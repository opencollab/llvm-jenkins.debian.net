#!/bin/bash
VERSION="23"
VERSION_2="230"
DEB=( unstable buster bullseye bookworm trixie )
UBUNTU=( focal jammy noble plucky questing resolute )
DISTROS=( "${DEB[@]}" "${UBUNTU[@]}" )
for d in "${DISTROS[@]}"
do
	echo $d
	sh create-new-job.sh $d $VERSION release/$VERSION.x $VERSION
# sh create-new-job.sh unstable 3.5 release_35 3.5
	if test "$d" == "unstable"; then
		d=""
	else
		d="-$d"
	fi
	echo "sed -i -e 's|llvm-toolchain$d-binaries,|llvm-toolchain$d-binaries, llvm-toolchain$d-$VERSION-binaries,|' ../llvm-toolchain$d-binaries-sync/config.xml"
done
echo "update the sync job to upload the version (by hand in the interface) - links at the end"
echo "Disable i386 on recent versions of Ubuntu"
echo "Make sure that the label on Debian is set for i386"
echo "mv *$VERSION* ../"
echo "in jenkins, reload the configuration"
echo "create a group"
echo "Disable the old version when ready"
D=$(echo "{$DISTROS}"| sed -e "s| |,|g")
echo "Update test-install.sh & update the build node (image-update.sh)"
echo "Update llvm.sh"
echo "Bump llvm-defaults to $((VERSION + 1)) on its snapshot branch (merge master first, LV + REL_NO_$((VERSION + 1))0 in debian/rules,"
echo "  like 'default to 24' 8a25fea), push, run the llvm-defaults-*-source jobs: otherwise clang -> clang-$VERSION"
echo "  is uninstallable in every snapshot pocket and all the integration tests fail."
echo "Update https://github.com/opencollab/llvm-toolchain-integration-test-suite/edit/main/.github/workflows/CI.yml"
echo "edit https://github.com/opencollab/llvm-jenkins.debian.net/blob/master/install-tests/test.sh to add the new version"
echo "You can also disable the previous version with:"
cat << EOF
import hudson.model.*

jenkins = Hudson.instance
jenkins.instance.getView("13").items.each { item ->
    println "\nJob: $item.name"
    item.disabled = true
}
EOF
echo "in https://llvm-jenkins.debian.net/script"

for d in "${DISTROS[@]}"
do
    # sh create-new-job.sh unstable 3.5 release_35 3.5
    if test "$d" == "unstable"; then
        d=""
    else
        d="-$d"
    fi
    echo "https://llvm-jenkins.debian.net/view/sync/job/llvm-toolchain$d-binaries-sync/configure"
done


for d in "${DISTROS[@]}"; do
    ARCH="amd64 source s390x arm64"

    # Check if $d is in DEB
    for deb_distro in "${DEB[@]}"; do
        if [[ "$d" == "$deb_distro" ]]; then
            ARCH="amd64 i386 source s390x arm64"
            break
        fi
    done
    if test "$d" == "unstable"; then
        n=""
    else
        n="-$d"
    fi
    if ! grep -q llvm-toolchain$n-$VERSION /srv/repository/$d/conf/distributions; then
	echo "
Codename: llvm-toolchain$n-$VERSION
Architectures: $ARCH
Components: main
UDebComponents: main
Tracking: minimal
SignWith: 6084F3CF814B57C1CF12EFD515CF4D18AF4F7421
" >> /srv/repository/$d/conf/distributions
    fi
done

# The stanzas above land on the master only; without them a node's publish step dies
# with "has the wrong architecture to add it to ...". Push them out, as new-distro.sh does.
echo "run the following commands on jenkins-master to give the other nodes the new codename:"
for d in "${DISTROS[@]}"; do
    for h in "jenkins@10.132.0.38" "llvm-jenkins-s390x-1.debian.net"; do
        echo "scp /srv/repository/$d/conf/distributions $h:/srv/repository/$d/conf/distributions"
    done
done
