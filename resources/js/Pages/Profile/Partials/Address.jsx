import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Transition } from '@headlessui/react';
import { useForm, usePage } from '@inertiajs/react';

function parseAddress(rawAddress) {
    if (typeof rawAddress !== 'string' || rawAddress === '') {
        return {
            province: '',
            city: '',
            district: '',
            village: '',
            detail: '',
        };
    }

    try {
        const decoded = JSON.parse(rawAddress);

        if (decoded && typeof decoded === 'object' && !Array.isArray(decoded)) {
            return {
                province: decoded.province ?? '',
                city: decoded.city ?? '',
                district: decoded.district ?? '',
                village: decoded.village ?? '',
                detail: decoded.detail ?? '',
            };
        }
    } catch {
        // Fallback for legacy plain-text address values
    }

    return {
        province: '',
        city: '',
        district: '',
        village: '',
        detail: rawAddress,
    };
}

export default function Address({ className = '' }) {
    const user = usePage().props.auth.user;
    const initialAddress = parseAddress(user?.address);

    const { data, setData, patch, errors, processing, recentlySuccessful } =
        useForm({
            address_province: initialAddress.province,
            address_city: initialAddress.city,
            address_district: initialAddress.district,
            address_village: initialAddress.village,
            address_detail: initialAddress.detail,
            latitude: user?.latitude ?? '',
            longitude: user?.longitude ?? '',
        });

    const submit = (e) => {
        e.preventDefault();

        patch(route('profile.address.update'), {
            preserveScroll: true,
        });
    };

    return (
        <section className={className}>
            <header>
                <h2 className="text-lg font-medium text-gray-900">Address</h2>

                <p className="mt-1 text-sm text-gray-600">
                    Update your account&apos;s address and enter the coordinates
                    for your location in decimal degrees (for example,
                    -6.2000000 and 106.8166667).
                </p>
            </header>

            <form onSubmit={submit} className="mt-6 space-y-6">
                <div className="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <InputLabel
                            htmlFor="address_province"
                            value="Province"
                        />

                        <TextInput
                            id="address_province"
                            className="mt-1 block w-full"
                            value={data.address_province}
                            onChange={(e) =>
                                setData('address_province', e.target.value)
                            }
                            required
                            maxLength={255}
                            autoComplete="address-level1"
                        />

                        <InputError
                            className="mt-2"
                            message={errors.address_province}
                        />
                    </div>

                    <div>
                        <InputLabel
                            htmlFor="address_city"
                            value="City / Regency"
                        />

                        <TextInput
                            id="address_city"
                            className="mt-1 block w-full"
                            value={data.address_city}
                            onChange={(e) =>
                                setData('address_city', e.target.value)
                            }
                            required
                            maxLength={255}
                            autoComplete="address-level2"
                        />

                        <InputError
                            className="mt-2"
                            message={errors.address_city}
                        />
                    </div>

                    <div>
                        <InputLabel
                            htmlFor="address_district"
                            value="District"
                        />

                        <TextInput
                            id="address_district"
                            className="mt-1 block w-full"
                            value={data.address_district}
                            onChange={(e) =>
                                setData('address_district', e.target.value)
                            }
                            required
                            maxLength={255}
                            autoComplete="address-level3"
                        />

                        <InputError
                            className="mt-2"
                            message={errors.address_district}
                        />
                    </div>

                    <div>
                        <InputLabel
                            htmlFor="address_village"
                            value="Village / Sub-district"
                        />

                        <TextInput
                            id="address_village"
                            className="mt-1 block w-full"
                            value={data.address_village}
                            onChange={(e) =>
                                setData('address_village', e.target.value)
                            }
                            required
                            maxLength={255}
                            autoComplete="address-level4"
                        />

                        <InputError
                            className="mt-2"
                            message={errors.address_village}
                        />
                    </div>

                    <div className="sm:col-span-2">
                        <InputLabel
                            htmlFor="address_detail"
                            value="Address Details"
                        />

                        <textarea
                            id="address_detail"
                            rows={3}
                            className="mt-1 block w-full rounded-xl border-black1 bg-transparent shadow-sm focus:border-primary focus:ring-primary"
                            value={data.address_detail}
                            onChange={(e) =>
                                setData('address_detail', e.target.value)
                            }
                            required
                            maxLength={1000}
                            autoComplete="street-address"
                        />

                        <InputError
                            className="mt-2"
                            message={errors.address_detail}
                        />
                    </div>
                    <div>
                        <InputLabel htmlFor="latitude" value="Latitude" />
                        <TextInput
                            id="latitude"
                            type="number"
                            step="any"
                            min="-90"
                            max="90"
                            className="mt-1 block w-full"
                            value={data.latitude}
                            onChange={(e) => setData('latitude', e.target.value)}
                            required
                        />
                        <InputError className="mt-2" message={errors.latitude} />
                    </div>

                    <div>
                        <InputLabel htmlFor="longitude" value="Longitude" />
                        <TextInput
                            id="longitude"
                            type="number"
                            step="any"
                            min="-180"
                            max="180"
                            className="mt-1 block w-full"
                            value={data.longitude}
                            onChange={(e) => setData('longitude', e.target.value)}
                            required
                        />
                        <InputError className="mt-2" message={errors.longitude} />
                    </div>
                </div>

                <div className="flex items-center gap-4">
                    <PrimaryButton disabled={processing}>Save</PrimaryButton>

                    <Transition
                        show={recentlySuccessful}
                        enter="transition ease-in-out"
                        enterFrom="opacity-0"
                        leave="transition ease-in-out"
                        leaveTo="opacity-0"
                    >
                        <p className="text-sm text-gray-600">Saved.</p>
                    </Transition>
                </div>
            </form>
        </section>
    );
}
