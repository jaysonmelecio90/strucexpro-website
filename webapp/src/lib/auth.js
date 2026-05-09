import bcrypt from 'bcryptjs';
import { projman } from './db';
import { getSession } from './session';

export async function loginUser({ employeename, password }) {
  if (!employeename || !password) {
    return { ok: false, error: 'Please enter both username and password.' };
  }

  const user = await projman.projman_user.findUnique({
    where: { employeename },
  });

  if (!user) return { ok: false, error: 'User not found.' };

  const valid = await bcrypt.compare(password, user.passwordData);
  if (!valid) return { ok: false, error: 'Incorrect password.' };

  const session = await getSession();
  session.employeename = user.employeename;
  await session.save();

  return { ok: true, employeename: user.employeename };
}

export async function registerUser({
  software_id,
  employee_name,
  designation,
  password,
  password2,
}) {
  if (!software_id || !employee_name || !designation || !password || !password2) {
    return { ok: false, error: 'All fields are required.' };
  }
  if (password !== password2) {
    return { ok: false, error: 'Passwords do not match.' };
  }

  const validSoftwareId = await projman.projectmanagementsoftwareid.findUnique({
    where: { softwareid: software_id },
  });
  if (!validSoftwareId) {
    return { ok: false, error: 'Invalid Software ID. Please contact admin.' };
  }

  const existing = await projman.projman_user.findFirst({
    where: { employeename: employee_name, softwareid: software_id },
  });
  if (existing) {
    return { ok: false, error: 'Employee already exists. Try logging in.' };
  }

  const hashed = await bcrypt.hash(password, 10);
  await projman.projman_user.create({
    data: {
      softwareid: software_id,
      employeename: employee_name,
      designation,
      passwordData: hashed,
    },
  });

  const session = await getSession();
  session.employeename = employee_name;
  await session.save();

  return { ok: true, employeename: employee_name };
}

export async function logoutUser() {
  const session = await getSession();
  session.destroy();
}
