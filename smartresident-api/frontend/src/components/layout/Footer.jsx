import React from 'react';

const Footer = () => {
  return (
    <footer className="bg-gray-100 p-4 text-center text-sm text-gray-500 mt-auto">
      &copy; {new Date().getFullYear()} SmartResident App. All rights reserved.
    </footer>
  );
};

export default Footer;
