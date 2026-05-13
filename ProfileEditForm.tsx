"use client";

import * as React from "react";
import * as Avatar from "@radix-ui/react-avatar";
import * as Switch from "@radix-ui/react-switch";
import { motion, type Variants } from "framer-motion";
import { Controller, useForm, type SubmitHandler } from "react-hook-form";
import {
  ArrowLeft,
  CalendarDays,
  Check,
  ChevronDown,
  Heart,
  Loader2,
  Mail,
  MapPin,
  Phone,
  Save,
  Sparkles,
  UserRound,
  VenusAndMars,
} from "lucide-react";

type Gender = "male" | "female" | "other" | "";

export type ProfileFormValues = {
  fullName: string;
  email: string;
  phone: string;
  gender: Gender;
  dateOfBirth: string;
  location: string;
  bio: string;
  showBirthday: boolean;
};

export type ProfileEditFormProps = {
  defaultValues?: Partial<ProfileFormValues>;
  avatarUrl?: string;
  displayName?: string;
  subtitle?: string;
  onBack?: () => void;
  onSubmit?: SubmitHandler<ProfileFormValues>;
};

type BaseFieldProps = {
  label: string;
  icon?: React.ReactNode;
  error?: string;
  className?: string;
};

type FloatingInputProps = BaseFieldProps &
  Omit<React.InputHTMLAttributes<HTMLInputElement>, "className">;

type FloatingTextareaProps = BaseFieldProps &
  Omit<React.TextareaHTMLAttributes<HTMLTextAreaElement>, "className">;

type SelectOption = {
  label: string;
  value: string;
};

type FloatingSelectProps = BaseFieldProps &
  Omit<React.SelectHTMLAttributes<HTMLSelectElement>, "className"> & {
    options: SelectOption[];
    placeholder?: string;
  };

const defaultFormValues: ProfileFormValues = {
  fullName: "Pyae Phyoe Myat",
  email: "pyae@example.com",
  phone: "",
  gender: "",
  dateOfBirth: "",
  location: "Hlaing Township, Yangon",
  bio: "",
  showBirthday: false,
};

const genderOptions: SelectOption[] = [
  { label: "Male", value: "male" },
  { label: "Female", value: "female" },
  { label: "Other", value: "other" },
];

function cn(...classes: Array<string | false | null | undefined>): string {
  return classes.filter(Boolean).join(" ");
}

const pageVariants: Variants = {
  hidden: { opacity: 0 },
  visible: {
    opacity: 1,
    transition: {
      staggerChildren: 0.1,
      delayChildren: 0.08,
    },
  },
};

const sectionVariants: Variants = {
  hidden: { opacity: 0, y: 24, filter: "blur(8px)" },
  visible: {
    opacity: 1,
    y: 0,
    filter: "blur(0px)",
    transition: { duration: 0.55, ease: [0.22, 1, 0.36, 1] },
  },
};

const FloatingInput = React.forwardRef<HTMLInputElement, FloatingInputProps>(
  ({ label, icon, error, id, type = "text", ...props }, ref) => {
    const fieldId = id ?? React.useId();

    return (
      <div className="space-y-1.5">
        <div className="group relative">
          <span className="pointer-events-none absolute left-4 top-1/2 z-10 -translate-y-1/2 text-slate-400 transition-colors duration-200 group-focus-within:text-violet-500">
            {icon}
          </span>
          <input
            ref={ref}
            id={fieldId}
            type={type}
            placeholder=" "
            aria-invalid={Boolean(error)}
            className={cn(
              "peer h-14 w-full rounded-2xl border border-white/40 bg-white/55 px-4 pb-2 pt-6 text-sm font-semibold text-slate-900 shadow-[inset_0_1px_0_rgba(255,255,255,.75),0_16px_40px_rgba(59,130,246,.08)] outline-none backdrop-blur-xl transition-all duration-200",
              "placeholder:text-transparent focus:border-violet-300 focus:bg-white/80 focus:shadow-[0_0_0_4px_rgba(139,92,246,.14),0_18px_42px_rgba(79,70,229,.16)]",
              icon ? "pl-12" : "pl-4",
              error && "border-rose-300 focus:border-rose-400 focus:shadow-[0_0_0_4px_rgba(244,63,94,.14)]",
            )}
            {...props}
          />
          <label
            htmlFor={fieldId}
            className={cn(
              "pointer-events-none absolute top-2 z-10 origin-left text-[11px] font-black uppercase tracking-[0.18em] text-slate-500 transition-all duration-200",
              icon ? "left-12" : "left-4",
              "peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:text-sm peer-placeholder-shown:font-bold peer-placeholder-shown:normal-case peer-placeholder-shown:tracking-normal peer-placeholder-shown:text-slate-400",
              "peer-focus:top-2 peer-focus:translate-y-0 peer-focus:text-[11px] peer-focus:font-black peer-focus:uppercase peer-focus:tracking-[0.18em] peer-focus:text-violet-600",
            )}
          >
            {label}
          </label>
        </div>
        {error ? <p className="pl-1 text-xs font-bold text-rose-500">{error}</p> : null}
      </div>
    );
  },
);
FloatingInput.displayName = "FloatingInput";

const FloatingSelect = React.forwardRef<HTMLSelectElement, FloatingSelectProps>(
  ({ label, icon, error, id, options, placeholder = "Select one", ...props }, ref) => {
    const fieldId = id ?? React.useId();

    return (
      <div className="space-y-1.5">
        <div className="group relative">
          <span className="pointer-events-none absolute left-4 top-1/2 z-10 -translate-y-1/2 text-slate-400 transition-colors duration-200 group-focus-within:text-violet-500">
            {icon}
          </span>
          <select
            ref={ref}
            id={fieldId}
            required
            aria-invalid={Boolean(error)}
            className={cn(
              "peer h-14 w-full appearance-none rounded-2xl border border-white/40 bg-white/55 px-4 pb-2 pt-6 text-sm font-semibold text-slate-900 shadow-[inset_0_1px_0_rgba(255,255,255,.75),0_16px_40px_rgba(59,130,246,.08)] outline-none backdrop-blur-xl transition-all duration-200",
              "focus:border-violet-300 focus:bg-white/80 focus:shadow-[0_0_0_4px_rgba(139,92,246,.14),0_18px_42px_rgba(79,70,229,.16)]",
              icon ? "pl-12" : "pl-4",
              error && "border-rose-300 focus:border-rose-400 focus:shadow-[0_0_0_4px_rgba(244,63,94,.14)]",
            )}
            {...props}
          >
            <option value="" disabled>
              {placeholder}
            </option>
            {options.map((option) => (
              <option key={option.value} value={option.value}>
                {option.label}
              </option>
            ))}
          </select>
          <label
            htmlFor={fieldId}
            className={cn(
              "pointer-events-none absolute top-2 z-10 origin-left text-[11px] font-black uppercase tracking-[0.18em] text-slate-500 transition-all duration-200",
              icon ? "left-12" : "left-4",
              "peer-invalid:top-1/2 peer-invalid:-translate-y-1/2 peer-invalid:text-sm peer-invalid:font-bold peer-invalid:normal-case peer-invalid:tracking-normal peer-invalid:text-slate-400",
              "peer-focus:top-2 peer-focus:translate-y-0 peer-focus:text-[11px] peer-focus:font-black peer-focus:uppercase peer-focus:tracking-[0.18em] peer-focus:text-violet-600",
            )}
          >
            {label}
          </label>
          <ChevronDown className="pointer-events-none absolute right-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 transition-transform duration-200 group-focus-within:rotate-180 group-focus-within:text-violet-500" />
        </div>
        {error ? <p className="pl-1 text-xs font-bold text-rose-500">{error}</p> : null}
      </div>
    );
  },
);
FloatingSelect.displayName = "FloatingSelect";

const FloatingTextarea = React.forwardRef<HTMLTextAreaElement, FloatingTextareaProps>(
  ({ label, icon, error, id, rows = 5, ...props }, ref) => {
    const fieldId = id ?? React.useId();

    return (
      <div className="space-y-1.5">
        <div className="group relative">
          <span className="pointer-events-none absolute left-4 top-7 z-10 text-slate-400 transition-colors duration-200 group-focus-within:text-violet-500">
            {icon}
          </span>
          <textarea
            ref={ref}
            id={fieldId}
            rows={rows}
            placeholder=" "
            aria-invalid={Boolean(error)}
            className={cn(
              "peer min-h-36 w-full resize-y rounded-2xl border border-white/40 bg-white/55 px-4 pb-4 pt-7 text-sm font-semibold leading-6 text-slate-900 shadow-[inset_0_1px_0_rgba(255,255,255,.75),0_16px_40px_rgba(59,130,246,.08)] outline-none backdrop-blur-xl transition-all duration-200",
              "placeholder:text-transparent focus:border-violet-300 focus:bg-white/80 focus:shadow-[0_0_0_4px_rgba(139,92,246,.14),0_18px_42px_rgba(79,70,229,.16)]",
              icon ? "pl-12" : "pl-4",
              error && "border-rose-300 focus:border-rose-400 focus:shadow-[0_0_0_4px_rgba(244,63,94,.14)]",
            )}
            {...props}
          />
          <label
            htmlFor={fieldId}
            className={cn(
              "pointer-events-none absolute top-2 z-10 origin-left text-[11px] font-black uppercase tracking-[0.18em] text-slate-500 transition-all duration-200",
              icon ? "left-12" : "left-4",
              "peer-placeholder-shown:top-7 peer-placeholder-shown:text-sm peer-placeholder-shown:font-bold peer-placeholder-shown:normal-case peer-placeholder-shown:tracking-normal peer-placeholder-shown:text-slate-400",
              "peer-focus:top-2 peer-focus:text-[11px] peer-focus:font-black peer-focus:uppercase peer-focus:tracking-[0.18em] peer-focus:text-violet-600",
            )}
          >
            {label}
          </label>
        </div>
        {error ? <p className="pl-1 text-xs font-bold text-rose-500">{error}</p> : null}
      </div>
    );
  },
);
FloatingTextarea.displayName = "FloatingTextarea";

function Section({
  title,
  description,
  accent,
  children,
}: {
  title: string;
  description: string;
  accent: string;
  children: React.ReactNode;
}) {
  return (
    <motion.section
      variants={sectionVariants}
      className="relative overflow-hidden rounded-[2rem] border border-white/35 bg-white/45 p-5 shadow-[0_24px_70px_rgba(30,41,59,.14)] backdrop-blur-2xl sm:p-6"
    >
      <div className={cn("absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r", accent)} />
      <div className="mb-5">
        <h2 className="text-base font-black text-slate-950 sm:text-lg">{title}</h2>
        <p className="mt-1 text-sm font-medium text-slate-500">{description}</p>
      </div>
      {children}
    </motion.section>
  );
}

export default function ProfileEditForm({
  defaultValues,
  avatarUrl,
  displayName,
  subtitle = "Tune your public profile and privacy preferences.",
  onBack,
  onSubmit,
}: ProfileEditFormProps) {
  const {
    control,
    formState: { errors, isDirty, isSubmitting },
    handleSubmit,
    register,
  } = useForm<ProfileFormValues>({
    defaultValues: { ...defaultFormValues, ...defaultValues },
    mode: "onChange",
  });

  const mergedName = displayName ?? defaultValues?.fullName ?? defaultFormValues.fullName;

  const submit: SubmitHandler<ProfileFormValues> = async (values) => {
    if (onSubmit) {
      await onSubmit(values);
      return;
    }
    await new Promise((resolve) => setTimeout(resolve, 800));
    console.info("Profile values", values);
  };

  return (
    <main className="min-h-screen overflow-hidden bg-slate-950 text-slate-950">
      <div className="pointer-events-none fixed inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(59,130,246,.35),transparent_32%),radial-gradient(circle_at_82%_14%,rgba(168,85,247,.32),transparent_30%),radial-gradient(circle_at_50%_85%,rgba(124,58,237,.42),transparent_34%)]" />
      <div className="pointer-events-none fixed inset-0 opacity-35 [background-image:linear-gradient(rgba(255,255,255,.08)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,.08)_1px,transparent_1px)] [background-size:48px_48px]" />

      <header className="sticky top-0 z-30 border-b border-white/15 bg-white/15 backdrop-blur-2xl">
        <div className="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
          <button
            type="button"
            onClick={onBack}
            className="inline-flex h-11 items-center gap-2 rounded-2xl border border-white/25 bg-white/20 px-4 text-sm font-black text-white shadow-lg shadow-violet-950/20 backdrop-blur-xl transition hover:bg-white/30"
          >
            <ArrowLeft className="h-4 w-4" />
            Back
          </button>
          <div className="hidden items-center gap-2 rounded-full border border-white/20 bg-white/15 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-white/80 backdrop-blur-xl sm:flex">
            <Sparkles className="h-4 w-4 text-cyan-200" />
            Profile Studio
          </div>
        </div>
      </header>

      <motion.form
        variants={pageVariants}
        initial="hidden"
        animate="visible"
        onSubmit={handleSubmit(submit)}
        className="relative z-10 mx-auto max-w-6xl px-4 pb-16 pt-8 sm:px-6"
      >
        <motion.section
          variants={sectionVariants}
          className="relative overflow-hidden rounded-[2.25rem] border border-white/25 bg-white/20 shadow-[0_30px_90px_rgba(30,41,59,.28)] backdrop-blur-2xl"
        >
          <div className="h-56 bg-gradient-to-br from-blue-400 via-violet-500 to-purple-700">
            <div className="h-full w-full opacity-70 [background-image:radial-gradient(circle_at_18%_24%,rgba(255,255,255,.65)_0_8%,transparent_22%),radial-gradient(circle_at_82%_22%,rgba(255,255,255,.45)_0_6%,transparent_20%),radial-gradient(circle_at_48%_78%,rgba(255,255,255,.32)_0_7%,transparent_24%),linear-gradient(115deg,rgba(255,255,255,.2),transparent_46%)]" />
          </div>

          <div className="px-5 pb-7 sm:px-8">
            <div className="-mt-20 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
              <div className="flex items-end gap-5">
                <Avatar.Root className="relative flex h-36 w-36 shrink-0 items-center justify-center rounded-full border-4 border-white/80 bg-white/40 shadow-[0_0_0_10px_rgba(255,255,255,.18),0_22px_55px_rgba(79,70,229,.35)] backdrop-blur-xl">
                  <span className="absolute inset-0 rounded-full bg-gradient-to-br from-cyan-300 via-violet-400 to-fuchsia-500 opacity-40 blur-xl" />
                  <Avatar.Image
                    src={avatarUrl}
                    alt={mergedName}
                    className="relative h-full w-full rounded-full object-cover"
                  />
                  <Avatar.Fallback className="relative text-4xl font-black text-white">
                    {mergedName
                      .split(" ")
                      .map((part) => part[0])
                      .join("")
                      .slice(0, 2)
                      .toUpperCase()}
                  </Avatar.Fallback>
                </Avatar.Root>
                <div className="pb-2">
                  <h1 className="text-3xl font-black tracking-tight text-white drop-shadow-sm sm:text-5xl">
                    {mergedName}
                  </h1>
                  <p className="mt-2 max-w-xl text-sm font-semibold text-white/75 sm:text-base">{subtitle}</p>
                </div>
              </div>

              <div className="pb-2">
                <div className="rounded-2xl border border-white/25 bg-white/20 px-4 py-3 text-sm font-black text-white backdrop-blur-xl">
                  {isDirty ? "Unsaved changes" : "All changes saved"}
                </div>
              </div>
            </div>
          </div>
        </motion.section>

        <div className="mt-6 grid gap-6 lg:grid-cols-[1fr_.82fr]">
          <Section
            title="Personal Details"
            description="Core profile information shown across your social space."
            accent="from-blue-400 via-cyan-300 to-violet-500"
          >
            <div className="grid gap-4 sm:grid-cols-2">
              <FloatingInput
                label="Full Name"
                icon={<UserRound className="h-5 w-5" />}
                error={errors.fullName?.message}
                {...register("fullName", { required: "Full name is required" })}
              />
              <FloatingInput
                label="Email"
                type="email"
                icon={<Mail className="h-5 w-5" />}
                error={errors.email?.message}
                {...register("email", {
                  required: "Email is required",
                  pattern: {
                    value: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                    message: "Enter a valid email",
                  },
                })}
              />
              <FloatingInput
                label="Phone"
                type="tel"
                icon={<Phone className="h-5 w-5" />}
                error={errors.phone?.message}
                {...register("phone")}
              />
              <FloatingSelect
                label="Gender"
                icon={<VenusAndMars className="h-5 w-5" />}
                options={genderOptions}
                error={errors.gender?.message}
                {...register("gender", { required: "Choose a gender" })}
              />
              <FloatingInput
                label="Date of Birth"
                type="date"
                icon={<CalendarDays className="h-5 w-5" />}
                error={errors.dateOfBirth?.message}
                {...register("dateOfBirth")}
              />
              <FloatingInput
                label="Location"
                icon={<MapPin className="h-5 w-5" />}
                error={errors.location?.message}
                {...register("location")}
              />
            </div>
          </Section>

          <Section
            title="Privacy"
            description="Choose what friends can see on your public profile."
            accent="from-fuchsia-400 via-violet-500 to-purple-600"
          >
            <Controller
              control={control}
              name="showBirthday"
              render={({ field }) => (
                <div className="flex items-center justify-between gap-4 rounded-3xl border border-white/35 bg-white/45 p-4 shadow-inner shadow-white/40 backdrop-blur-xl">
                  <div>
                    <p className="text-sm font-black text-slate-950">Show Birthday</p>
                    <p className="mt-1 text-sm font-medium text-slate-500">
                      Let friends see your date of birth on your profile.
                    </p>
                  </div>
                  <Switch.Root
                    checked={field.value}
                    onCheckedChange={field.onChange}
                    className="relative h-8 w-14 rounded-full bg-slate-300 p-1 outline-none transition data-[state=checked]:bg-gradient-to-r data-[state=checked]:from-blue-500 data-[state=checked]:to-violet-600"
                  >
                    <Switch.Thumb className="block h-6 w-6 rounded-full bg-white shadow-lg transition-transform data-[state=checked]:translate-x-6" />
                  </Switch.Root>
                </div>
              )}
            />
          </Section>
        </div>

        <div className="mt-6">
          <Section
            title="About You"
            description="A short bio gives your profile more life and context."
            accent="from-violet-400 via-purple-500 to-indigo-600"
          >
            <FloatingTextarea
              label="Bio"
              icon={<Heart className="h-5 w-5" />}
              error={errors.bio?.message}
              {...register("bio", {
                maxLength: { value: 320, message: "Bio should stay under 320 characters" },
              })}
            />
          </Section>
        </div>

        <motion.div variants={sectionVariants} className="sticky bottom-5 z-20 mt-6 flex justify-end">
          <button
            type="submit"
            disabled={!isDirty || isSubmitting}
            className="group relative overflow-hidden rounded-2xl p-[2px] disabled:cursor-not-allowed disabled:opacity-50"
          >
            <span className="absolute inset-0 rounded-2xl bg-gradient-to-r from-blue-400 via-violet-500 to-purple-600 opacity-80 blur-lg transition group-hover:opacity-100" />
            <span className="relative flex h-14 items-center gap-2 rounded-2xl bg-gradient-to-r from-blue-500 via-violet-600 to-purple-700 px-6 text-sm font-black text-white shadow-[inset_0_1px_0_rgba(255,255,255,.35)]">
              {isSubmitting ? <Loader2 className="h-4 w-4 animate-spin" /> : isDirty ? <Save className="h-4 w-4" /> : <Check className="h-4 w-4" />}
              {isSubmitting ? "Saving..." : isDirty ? "Save Changes" : "Saved"}
            </span>
          </button>
        </motion.div>
      </motion.form>
    </main>
  );
}
